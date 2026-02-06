<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['tipo'] !== 'superadmin') {
    header("Location: login.php");
    exit();
}

include 'config/db.php';
$superadmin = $_SESSION['user']['nombre_completo'];

$totalUsuarios = $conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'];
$totalArchivos = $conn->query("SELECT COUNT(*) AS total FROM archivos")->fetch_assoc()['total'];
$totalCarpetas = $conn->query("SELECT COUNT(*) AS total FROM carpetas")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Superadmin | SmartFileSync</title>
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
        SmartFileSync | Superadmin
      </h1>
      <div class="flex items-center gap-5">
        <div class="flex items-center gap-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-full py-1 px-4 shadow-sm">
          <div class="w-9 h-9 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center text-white font-semibold shadow">
            <?= strtoupper(substr($superadmin, 0, 1)) ?>
          </div>
          <p class="text-sm text-gray-700">
            Hola, <strong><?= $superadmin ?></strong>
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
      <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-3">
        Panel de Superadmin
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Supervisa, administra y controla el sistema completo desde un solo lugar.
      </p>
    </section>

    <!-- Resumen -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <?php
      $resumen = [
        ["fa-users", "Usuarios", $totalUsuarios, "blue"],
        ["fa-file-alt", "Archivos", $totalArchivos, "green"],
        ["fa-folder", "Carpetas", $totalCarpetas, "yellow"]
      ];
      foreach ($resumen as [$icon, $titulo, $cantidad, $color]) {
        echo "
        <div class='group bg-white rounded-2xl border border-gray-100 shadow-md p-7 hover:shadow-2xl transition-all duration-300 text-center'>
          <div class='w-14 h-14 flex items-center justify-center rounded-xl bg-{$color}-100 text-{$color}-600 text-2xl mb-5 group-hover:bg-gradient-to-r group-hover:from-{$color}-500 group-hover:to-{$color}-600 group-hover:text-white transition'>
            <i class='fas $icon'></i>
          </div>
          <h3 class='text-lg font-semibold text-gray-800 mb-1'>Total de $titulo</h3>
          <p class='text-3xl font-bold text-{$color}-600'>$cantidad</p>
        </div>";
      }
      ?>
    </section>

    <!-- Acciones -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $acciones = [
        ["gestionar_usuarios.php", "fa-user-cog", "Gestionar Usuarios", "Editar, bloquear o eliminar usuarios.", "blue"],
        ["backup.php", "fa-database", "Respaldo BD", "Descargar copia de seguridad de la base de datos.", "purple"],
        ["registros_sistema.php", "fa-clipboard-list", "Registros del sistema", "Ver acciones de admins y usuarios.", "yellow"]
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

     <!-- Eliminar BD -->
<button onclick="validarEliminacion()" 
        class="group relative bg-white rounded-2xl border border-gray-100 shadow-md p-7 hover:shadow-2xl transition-all duration-300 overflow-hidden text-center w-full">
  <div class="w-14 h-14 flex items-center justify-center rounded-xl bg-red-100 text-red-600 text-2xl mb-5 group-hover:bg-gradient-to-r group-hover:from-red-500 group-hover:to-red-600 group-hover:text-white transition">
    <i class="fas fa-exclamation-triangle"></i>
  </div>
  <h3 class="text-lg font-semibold text-red-700 mb-1">Eliminar Base de Datos</h3>
  <p class="text-sm text-gray-500 mb-4">Borrar todo el contenido del sistema.</p>
  <span class="px-4 py-2 bg-red-600 text-white text-sm rounded-xl hover:bg-red-700 transition inline-block">
    Eliminar todo
  </span>
</button>

<script>
function validarEliminacion() {
  if (!confirm("⚠️ ¿Estás absolutamente seguro de eliminar la base de datos?")) return;

  if (!confirm("⚠️ Esta acción es IRREVERSIBLE. ¿Seguro que deseas continuar?")) return;

  if (!confirm("⚠️ Última advertencia. Se perderán TODOS los datos. ¿Confirmas la eliminación?")) return;

  let password = prompt("🔑 Ingresa tu contraseña de superadmin para confirmar:");
  if (!password || password.trim() === "") {
    alert("❌ No ingresaste la contraseña. Operación cancelada.");
    return;
  }

  // Crear formulario oculto y enviarlo con la contraseña
  let form = document.createElement("form");
  form.method = "POST";
  form.action = "eliminar_bd.php";

  let input = document.createElement("input");
  input.type = "hidden";
  input.name = "superadmin_pass";
  input.value = password;
  form.appendChild(input);

  document.body.appendChild(form);
  form.submit();
}
</script>

    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-white/90 backdrop-blur-sm border-t mt-20">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
      &copy; <?= date("Y") ?> <strong>SmartFileSync</strong> | Panel Superadmin
    </div>
  </footer>

</body>
</html>
