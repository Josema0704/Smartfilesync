<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['tipo'] !== 'superadmin') {
    header("Location: login.php");
    exit();
}
include 'config/db.php';

// --- BORRAR REGISTROS ANTIGUOS --- //
$total = $conn->query("SELECT COUNT(*) as total FROM logs")->fetch_assoc()['total'];
if ($total > 5) {
    $conn->query("DELETE FROM logs WHERE id NOT IN (
        SELECT id FROM (
            SELECT id FROM logs ORDER BY fecha DESC LIMIT 5
        ) as recientes
    )");
}

// --- OBTENER SOLO LOS 5 MÁS NUEVOS --- //
$registros = $conn->query("SELECT * FROM logs ORDER BY fecha DESC LIMIT 5");

$superadmin = $_SESSION['user']['nombre_completo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>📑 Registros del Sistema - SmartFileSync</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex flex-col font-['Inter']">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-extrabold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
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
        <a href="panel_superadmin.php" 
           class="px-4 py-2 text-blue-600 border border-blue-300 rounded-xl bg-white hover:bg-blue-50 hover:shadow-md text-sm font-semibold transition flex items-center gap-2">
          <i class="fas fa-arrow-left"></i> Volver
        </a>
        <a href="logout.php" 
           class="px-4 py-2 text-red-600 border border-red-300 rounded-xl bg-white hover:bg-red-50 hover:shadow-md text-sm font-semibold transition flex items-center gap-2">
          <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
        </a>
      </div>
    </div>
  </header>

  <!-- Main -->
  <main class="flex-1 max-w-6xl mx-auto px-6 py-12 space-y-10">
    <!-- Encabezado -->
    <section class="text-center">
      <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-3">
        📑 Registros del Sistema
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Se muestran los <strong>5 registros más recientes</strong> del sistema. Los más antiguos se eliminan automáticamente.
      </p>
    </section>

    <!-- Tabla -->
    <section class="bg-white/80 backdrop-blur-md border border-gray-200 shadow-lg rounded-2xl overflow-hidden">
      <table class="w-full table-auto text-sm text-left">
        <thead class="bg-gradient-to-r from-indigo-100 to-purple-100 text-gray-700">
          <tr>
            <th class="p-4">👤 Usuario</th>
            <th class="p-4">⚡ Acción</th>
            <th class="p-4">⏰ Fecha</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php while($log = $registros->fetch_assoc()): ?>
          <tr class="hover:bg-indigo-50/50 transition">
            <td class="p-4 font-medium text-gray-800"><?= htmlspecialchars($log['usuario']) ?></td>
            <td class="p-4 text-gray-600"><?= htmlspecialchars($log['accion']) ?></td>
            <td class="p-4 text-gray-500"><?= htmlspecialchars($log['fecha']) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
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
