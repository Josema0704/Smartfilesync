<?php 
session_start();
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['user']['id_usuario'];

$sql = "
SELECT a.id_archivo, a.nombre_archivo, a.ruta_local, a.categoria, a.fecha_subida, u.nombre_completo AS compartido_por
FROM archivos_compartidos ac
INNER JOIN archivos a ON ac.id_archivo = a.id_archivo
INNER JOIN usuarios u ON ac.id_usuario_origen = u.id_usuario
WHERE ac.id_usuario_destino = $id_usuario
ORDER BY ac.fecha_compartido DESC
";

$res = $conn->query($sql);

function obtener_icono($archivo) {
    $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
    return match($ext) {
        'jpg', 'jpeg', 'png', 'webp', 'gif' => "<img src='$archivo' class='h-40 w-full object-cover rounded-lg shadow-sm' alt='Imagen'>",
        'mp3', 'wav', 'ogg' => "<div class='text-6xl text-blue-400'>🎵</div>",
        'mp4', 'mov', 'avi' => "<div class='text-6xl text-purple-400'>🎥</div>",
        'pdf', 'doc', 'docx', 'ppt', 'xls', 'txt' => "<div class='text-6xl text-red-400'>📄</div>",
        default => "<div class='text-6xl text-gray-400'>📦</div>"
    };
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Archivos Compartidos</title>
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

  <main class="max-w-7xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
      <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
        📂 Archivos compartidos contigo
      </h1>
      <p class="text-gray-600 mt-2">Consulta y gestiona los archivos que otros usuarios han compartido</p>
    </div>

    <?php if ($res->num_rows > 0): ?>
      <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        <?php while ($a = $res->fetch_assoc()): ?>
          <div class="bg-white/95 backdrop-blur-md border border-gray-100 rounded-2xl p-6 shadow-lg hover:shadow-xl transition flex flex-col">

            <div class="mb-4 flex justify-center">
              <?= obtener_icono($a['ruta_local']) ?>
            </div>

            <p class="text-base font-semibold text-gray-900 truncate"><?= htmlspecialchars($a['nombre_archivo']) ?></p>
            <p class="text-sm text-gray-500 mt-1"><?= htmlspecialchars($a['categoria']) ?> · <?= $a['fecha_subida'] ?></p>
            <p class="text-xs text-gray-400 mt-1">Compartido por: <span class="font-medium text-gray-600"><?= htmlspecialchars($a['compartido_por']) ?></span></p>
            
            <div class="mt-4 flex gap-2">
              <a href="ver_archivo.php?id_archivo=<?= $a['id_archivo'] ?>" 
                 class="flex-1 inline-flex items-center justify-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition text-xs">
                <i class="fas fa-eye"></i> Ver
              </a>
              <a href="<?= $a['ruta_local'] ?>" download
                 class="flex-1 inline-flex items-center justify-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-md hover:bg-green-200 transition text-xs">
                <i class="fas fa-download"></i> Descargar
              </a>
            </div>

          </div>
        <?php endwhile; ?>
      </section>
    <?php else: ?>
      <section class="text-center mt-20">
        <i class="fas fa-folder-open text-5xl text-gray-400 mb-4"></i>
        <p class="text-lg text-gray-600">No tienes archivos compartidos aún.</p>
        <p class="text-sm text-gray-400 mt-2">Cuando alguien comparta archivos contigo, aparecerán aquí.</p>
      </section>
    <?php endif; ?>
  </main>
</body>
</html>
