<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['tipo'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'config/db.php';
$admin = $_SESSION['user']['nombre_completo'];

// Contar solo usuarios con rol "usuario"
$totalUsuarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios WHERE tipo = 'usuario'")->fetch_assoc()['total'];

// Contar archivos totales (se mantiene igual)
$totalArchivos = $conn->query("SELECT COUNT(*) AS total FROM archivos")->fetch_assoc()['total'];

// Usuarios recientes solo de rol "usuario"
$usuariosRecientes = $conn->query("SELECT nombre_completo, correo, fecha_registro 
                                   FROM usuarios 
                                   WHERE tipo = 'usuario' 
                                   ORDER BY fecha_registro DESC 
                                   LIMIT 5");

// Conteo de archivos por categoría
$categorias = ['Imagen', 'Audio', 'Documento', 'Video', 'Otros'];
$conteos = [];
foreach ($categorias as $cat) {
    $sql = "SELECT COUNT(*) AS total FROM archivos WHERE categoria = '$cat'";
    $res = $conn->query($sql);
    $conteos[$cat] = $res->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Admin | SmartFileSync</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex flex-col font-['Inter']">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
        SmartFileSync | Admin
      </h1>
      <div class="flex items-center gap-5">
        <div class="flex items-center gap-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-full py-1 px-4 shadow-sm">
          <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-semibold shadow">
            <?= strtoupper(substr($admin, 0, 1)) ?>
          </div>
          <p class="text-sm text-gray-700">
            Hola, <strong><?= $admin ?></strong>
          </p>
        </div>
        <a href="logout.php" 
           class="px-4 py-2 text-red-600 border border-red-300 rounded-xl bg-white hover:bg-red-50 hover:shadow-md text-sm font-semibold transition flex items-center gap-2">
          <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
      </div>
    </div>
  </header>

  <!-- Main -->
  <main class="flex-1 max-w-7xl mx-auto px-6 py-12 space-y-16">

    <!-- Encabezado -->
    <section class="text-center">
      <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent mb-3">
        Panel de Administración
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Gestiona usuarios, revisa archivos y supervisa la actividad general del sistema.
      </p>
    </section>

    <!-- Resumen -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <div class="group bg-white rounded-2xl border border-gray-100 shadow-md p-7 hover:shadow-2xl transition-all duration-300 text-center">
        <div class="w-14 h-14 flex items-center justify-center rounded-xl bg-blue-100 text-blue-600 text-2xl mb-5 group-hover:bg-gradient-to-r group-hover:from-blue-500 group-hover:to-indigo-600 group-hover:text-white transition">
          <i class="fas fa-users"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-1">Total de Usuarios</h3>
        <p class="text-3xl font-bold text-blue-600"><?= $totalUsuarios ?></p>
      </div>

      <div class="group bg-white rounded-2xl border border-gray-100 shadow-md p-7 hover:shadow-2xl transition-all duration-300 text-center">
        <div class="w-14 h-14 flex items-center justify-center rounded-xl bg-green-100 text-green-600 text-2xl mb-5 group-hover:bg-gradient-to-r group-hover:from-green-500 group-hover:to-green-600 group-hover:text-white transition">
          <i class="fas fa-file-alt"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-1">Total de Archivos</h3>
        <p class="text-3xl font-bold text-green-600"><?= $totalArchivos ?></p>
      </div>
    </section>

    <!-- Archivos por categoría -->
    <section>
      <h2 class="text-2xl font-bold text-blue-700 mb-6 flex items-center gap-2">
        <i class="fas fa-chart-pie"></i> Archivos por Categoría
      </h2>
      <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
        <?php foreach ($conteos as $cat => $count): ?>
        <div class="group bg-white rounded-2xl border border-gray-100 shadow-md p-6 text-center hover:shadow-xl transition-all duration-300">
          <h3 class="text-lg font-semibold text-gray-700"><?= $cat ?></h3>
          <p class="text-3xl font-bold text-indigo-600"><?= $count ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Usuarios recientes -->
    <section>
      <h2 class="text-2xl font-bold text-blue-700 mb-6 flex items-center gap-2">
        <i class="fas fa-user-clock"></i> Usuarios recientes
      </h2>
      <div class="bg-white rounded-2xl border border-gray-100 shadow-md overflow-hidden">
        <table class="w-full text-sm text-left text-gray-700">
          <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 text-xs text-gray-600 uppercase border-b">
            <tr>
              <th class="px-4 py-3">Nombre</th>
              <th class="px-4 py-3">Correo</th>
              <th class="px-4 py-3">Fecha de registro</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($u = $usuariosRecientes->fetch_assoc()): ?>
            <tr class="border-b hover:bg-blue-50 transition">
              <td class="px-4 py-3"><?= $u['nombre_completo'] ?></td>
              <td class="px-4 py-3"><?= $u['correo'] ?></td>
              <td class="px-4 py-3"><?= date("d/m/Y H:i", strtotime($u['fecha_registro'])) ?></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Acciones -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <a href="gestionar_usu.php" class="group bg-white rounded-2xl border border-gray-100 shadow-md p-7 hover:shadow-2xl transition-all duration-300">
        <div class="w-14 h-14 flex items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 text-2xl mb-5 group-hover:bg-gradient-to-r group-hover:from-indigo-500 group-hover:to-purple-600 group-hover:text-white transition">
          <i class="fas fa-user-cog"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-1">Gestionar Usuarios</h3>
        <p class="text-sm text-gray-500">Editar, eliminar o ver información general.</p>
      </a>

      <div class="group bg-white rounded-2xl border border-gray-100 shadow-md p-7 hover:shadow-2xl transition-all duration-300 text-center">
        <div class="w-14 h-14 flex items-center justify-center rounded-xl bg-green-100 text-green-600 text-2xl mb-5 group-hover:bg-gradient-to-r group-hover:from-green-500 group-hover:to-green-600 group-hover:text-white transition">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-1">Privacidad respetada</h3>
        <p class="text-sm text-gray-500">Los archivos de los usuarios no son accesibles por el administrador.</p>
      </div>
    </section>

  </main>

  <!-- Footer -->
  <footer class="bg-white/90 backdrop-blur-sm border-t mt-20">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
      &copy; <?= date("Y") ?> <strong>SmartFileSync</strong> | Panel Admin
    </div>
  </footer>

</body>
</html>
