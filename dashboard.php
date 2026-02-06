<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$usuario = $_SESSION['user']['nombre_completo'];
$idUsuario = $_SESSION['user']['id_usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard - SmartFileSync</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex flex-col font-['Inter']">

  <header class="bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">SmartFileSync</h1>
      <div class="flex items-center gap-5">
        <div class="flex items-center gap-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-full py-1 px-4 shadow-sm">
          <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-semibold shadow">
            <?= strtoupper(substr($usuario, 0, 1)) ?>
          </div>
          <p class="text-sm text-gray-700">
            Hola, <strong><?= $usuario ?></strong>
          </p>
        </div>
        <a href="editar_perfil.php?id=<?= $idUsuario ?>" 
           class="text-blue-600 hover:text-indigo-700 text-sm font-medium flex items-center gap-2 transition">
          <i class="fas fa-user-edit"></i> Editar
        </a>
        <a href="logout.php" 
           class="px-4 py-2 text-red-600 border border-red-300 rounded-xl bg-white hover:bg-red-50 hover:shadow-md text-sm font-semibold transition flex items-center gap-2">
          <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl mx-auto px-6 py-12 space-y-16">

    <section class="text-center">
      <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent mb-3">
        Panel de Control
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Administra y organiza tus archivos con seguridad y accede a ellos desde cualquier dispositivo.
      </p>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
      <?php
      $acciones = [
        ["subir.php", "fa-cloud-upload-alt", "Subir archivos", "Carga archivos de manera segura.", "blue"],
        ["historial.php", "fa-history", "Historial", "Consulta tus archivos recientes.", "green"],
        ["carpetas.php", "fa-folder", "Carpetas", "Organiza en carpetas personalizadas.", "purple"],
        ["archivos_compartidos.php", "fa-share-alt", "Compartidos", "Accede a archivos compartidos contigo.", "orange"]
      ];

      foreach ($acciones as [$url, $icon, $titulo, $desc, $color]) {
          echo "
          <a href='$url' class='group relative bg-white rounded-2xl border border-gray-100 shadow-md p-7 hover:shadow-2xl transition-all duration-300 overflow-hidden'>
            <div class='w-14 h-14 flex items-center justify-center rounded-xl bg-{$color}-100 text-{$color}-600 text-2xl mb-5 group-hover:bg-gradient-to-r group-hover:from-{$color}-500 group-hover:to-{$color}-600 group-hover:text-white transition'>
              <i class='fas $icon'></i>
            </div>
            <h3 class='text-lg font-semibold text-gray-800 mb-1'>$titulo</h3>
            <p class='text-sm text-gray-500'>$desc</p>
          </a>";
      }
      ?>
    </section>

    <section>
      <div class="flex items-center justify-between mb-8">
        <h3 class="text-2xl font-bold text-gray-800">Categorías de archivos</h3>
        <a href="ver_archivos.php" class="text-blue-600 hover:text-indigo-700 text-sm font-medium flex items-center gap-1 transition">
          Ver todos <i class="fas fa-arrow-right"></i>
        </a>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <?php
        $categorias = [
          'Imagen' => '📷',
          'Audio' => '🎵',
          'Documento' => '📄',
          'Video' => '🎞️',
          'Otros' => '📦'
        ];
        foreach ($categorias as $nombre => $icono) {
            echo "
            <a href='ver_archivos.php?cat=$nombre' class='relative bg-white/70 backdrop-blur-md border border-gray-200 rounded-2xl p-6 text-center shadow-sm hover:shadow-xl transition group overflow-hidden'>
              <div class='text-4xl mb-3 group-hover:scale-110 transition-transform'>$icono</div>
              <h4 class='text-base font-semibold text-gray-800 group-hover:text-blue-600 transition'>$nombre</h4>
              <div class='absolute inset-0 bg-gradient-to-br from-blue-500/10 to-indigo-500/10 opacity-0 group-hover:opacity-100 transition rounded-2xl'></div>
            </a>";
        }
        ?>
      </div>
    </section>

  </main>

  <footer class="bg-white/90 backdrop-blur-sm border-t mt-20">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
      &copy; <?= date("Y") ?> <strong>SmartFileSync</strong>. Todos los derechos reservados.
    </div>
  </footer>

</body>
</html>
