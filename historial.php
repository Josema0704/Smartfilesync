<?php 
session_start();
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['user']['id_usuario'];

$sql = "
  SELECT h.fecha_acceso, h.dispositivo, a.nombre_archivo, a.categoria, a.id_archivo
  FROM historial_accesos h
  INNER JOIN archivos a ON h.id_archivo = a.id_archivo
  WHERE h.id_usuario = $id_usuario
  ORDER BY h.fecha_acceso DESC
";

$res = $conn->query($sql);
if (!$res) {
    die("Error al obtener historial: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Historial de Accesos - SmartFileSync</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen font-['Inter']">

  <div class="absolute top-6 left-6">
    <a href="dashboard.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium transition">
      <i class="fas fa-arrow-left mr-2"></i> Volver al panel
    </a>
  </div>

  <div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-6xl bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-10 border border-gray-100">

      <div class="text-center mb-10">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
          📜 Historial de accesos a archivos
        </h1>
        <p class="text-gray-600 mt-2">Consulta los dispositivos y fechas de tus accesos</p>
      </div>

      <?php if ($res->num_rows > 0): ?>
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-md">
          <table class="min-w-full text-sm">
            <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-xs uppercase tracking-wider">
              <tr>
                <th class="px-5 py-3 text-left">Archivo</th>
                <th class="px-5 py-3 text-left">Categoría</th>
                <th class="px-5 py-3 text-left">Dispositivo</th>
                <th class="px-5 py-3 text-left">Fecha de acceso</th>
                <th class="px-5 py-3 text-left">Acción</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <?php while ($row = $res->fetch_assoc()): ?>
                <tr class="hover:bg-blue-50 transition">
                  <td class="px-5 py-3 font-medium text-gray-800"><?= htmlspecialchars($row['nombre_archivo']) ?></td>
                  <td class="px-5 py-3 text-gray-600"><?= htmlspecialchars($row['categoria']) ?></td>
                  <td class="px-5 py-3 text-gray-600"><?= htmlspecialchars($row['dispositivo']) ?></td>
                  <td class="px-5 py-3 text-gray-500"><?= $row['fecha_acceso'] ?></td>
                  <td class="px-5 py-3">
                    <a href="ver_archivo.php?id_archivo=<?= $row['id_archivo'] ?>" 
                       class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition text-xs font-medium">
                      <i class="fas fa-eye"></i> Ver archivo
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-center py-16">
          <i class="fas fa-folder-open text-5xl text-gray-400 mb-4"></i>
          <p class="text-lg text-gray-600">No has accedido a ningún archivo aún.</p>
          <p class="text-sm text-gray-400 mt-2">Cuando interactúes con tus archivos, aparecerán aquí.</p>
        </div>
      <?php endif; ?>

    </div>
  </div>

</body>
</html>
