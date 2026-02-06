<?php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING);
ini_set('display_errors', 1);

session_start();
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['user']['id_usuario'];
$carpetas = $conn->query("SELECT * FROM carpetas WHERE id_usuario = $id_usuario");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])) {
    $archivo = $_FILES['archivo'];
    $nombre_original = basename($archivo['name']);
    $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));
    $id_carpeta = isset($_POST['id_carpeta']) && $_POST['id_carpeta'] !== "" ? intval($_POST['id_carpeta']) : "NULL";

    $categoria = match($extension) {
        'jpg', 'jpeg', 'png', 'gif', 'webp' => 'Imagen',
        'mp3', 'wav', 'ogg' => 'Audio',
        'mp4', 'mov', 'avi' => 'Video',
        'pdf', 'doc', 'docx', 'xls', 'ppt', 'txt' => 'Documento',
        default => 'Otros'
    };

    $ruta_carpeta = "uploads/$categoria/";
    if (!is_dir($ruta_carpeta)) mkdir($ruta_carpeta, 0777, true);

    $nombre_archivo = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $nombre_original);
    $ruta_completa = $ruta_carpeta . $nombre_archivo;

    if (move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
        $sql = "INSERT INTO archivos (id_usuario, nombre_archivo, tipo_archivo, ruta_local, categoria, id_carpeta) 
                VALUES ($id_usuario, '$nombre_original', '$extension', '$ruta_completa', '$categoria', $id_carpeta)";
        $conn->query($sql);
        $msg = "✅ Archivo subido correctamente.";
    } else {
        $msg = "❌ Error al mover el archivo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Subir archivo - SmartFileSync</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen font-['Inter']">

  <div class="absolute top-6 left-6">
    <a href="dashboard.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium transition">
      <i class="fas fa-arrow-left mr-2"></i> Volver al panel
    </a>
  </div>

  <div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-lg bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-10 border border-gray-100">

      <div class="text-center mb-10">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
          <i class="fas fa-cloud-upload-alt"></i> Subir archivo
        </h1>
        <p class="text-gray-600 mt-2">Carga y clasifica tus archivos de manera sencilla</p>
      </div>

      <?php if (isset($msg)): ?>
        <div class="mb-6 px-4 py-3 rounded-lg text-sm font-medium shadow-sm
          <?= str_contains($msg, '✅') ? 'bg-green-100 text-green-800 border border-green-300' :
               'bg-red-100 text-red-700 border border-red-300' ?>">
          <?= $msg ?>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <div>
          <label class="block mb-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-file"></i> Selecciona un archivo
          </label>
          <input type="file" name="archivo" required
            class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
        </div>

        <div>
          <label class="block mb-2 text-sm font-semibold text-gray-700">
            <i class="fas fa-folder"></i> Carpeta personalizada (opcional)
          </label>
          <select name="id_carpeta"
            class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            <option value="">📂 Sin carpeta</option>
            <?php while ($c = $carpetas->fetch_assoc()): ?>
              <option value="<?= $c['id_carpeta'] ?>"><?= htmlspecialchars($c['nombre_carpeta']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <button type="submit"
          class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:opacity-90 text-white font-semibold rounded-lg shadow-md transition flex items-center justify-center gap-2">
          <i class="fas fa-upload"></i> Subir archivo
        </button>
      </form>

    </div>
  </div>

</body>
</html>
