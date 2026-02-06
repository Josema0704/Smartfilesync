<?php
session_start();
include 'config/db.php';
if (!isset($_SESSION['user'])) exit();

$id_usuario = $_SESSION['user']['id_usuario'];
$id_carpeta = intval($_GET['id']);


$carpeta = $conn->query("SELECT * FROM carpetas WHERE id_carpeta = $id_carpeta AND id_usuario = $id_usuario")->fetch_assoc();
if (!$carpeta) die("❌ Carpeta no encontrada");

$archivos = $conn->query("SELECT * FROM archivos WHERE id_carpeta = $id_carpeta");


function obtener_icono($archivo) {
    $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
    return match($ext) {
        'jpg', 'jpeg', 'png', 'webp', 'gif' => "<img src='$archivo' class='h-32 w-full object-cover rounded-md' alt='Imagen'>",
        'mp3', 'wav', 'ogg' => "<div class='text-5xl'>🎵</div>",
        'mp4', 'mov', 'avi' => "<div class='text-5xl'>🎥</div>",
        'pdf', 'doc', 'docx', 'ppt', 'xls', 'txt' => "<div class='text-5xl'>📄</div>",
        default => "<div class='text-5xl'>📦</div>"
    };
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carpeta: <?= htmlspecialchars($carpeta['nombre_carpeta']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="estilos.css"> 
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen font-sans">


  <header class="px-6 py-4">
    <a href="carpetas.php" class="text-blue-600 hover:underline text-sm font-medium">← Volver a Carpetas</a>
  </header>


  <main class="max-w-7xl mx-auto px-6 pb-16">
    <h1 class="text-3xl font-bold text-center text-blue-600 mb-10">
      Carpeta: <?= htmlspecialchars($carpeta['nombre_carpeta']) ?>
    </h1>

    <?php if ($archivos->num_rows > 0): ?>
      <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        <?php while ($a = $archivos->fetch_assoc()): ?>
          <div class="bg-white p-5 rounded-xl shadow-md border border-gray-200 hover:shadow-lg transition transform hover:scale-[1.02]">
            <div class="mb-4">
              <?= obtener_icono($a['ruta_local']) ?>
            </div>
            <p class="text-base font-semibold text-gray-900 truncate"><?= htmlspecialchars($a['nombre_archivo']) ?></p>
            <p class="text-sm text-gray-500 mt-1"><?= $a['categoria'] ?> · <?= $a['fecha_subida'] ?></p>
            <div class="mt-4 flex justify-between text-sm text-blue-600">
              <a href="<?= $a['ruta_local'] ?>" target="_blank" class="hover:underline">Ver</a>
              <a href="<?= $a['ruta_local'] ?>" download class="hover:underline">Descargar</a>
            </div>
          </div>
        <?php endwhile; ?>
      </section>
    <?php else: ?>
      <section class="text-center mt-20">
        <p class="text-lg text-gray-600">Esta carpeta está vacía.</p>
        <p class="text-sm text-gray-400 mt-2">Puedes subir archivos y asignarlos desde el panel principal.</p>
      </section>
    <?php endif; ?>
  </main>

</body>
</html>
