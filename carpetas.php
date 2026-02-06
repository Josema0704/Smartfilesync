<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit();
}

$id_usuario = $_SESSION['user']['id_usuario'];
$msg = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
  $nombre = trim($_POST['nombre']);
  if ($nombre == "") {
    $error = "El nombre de la carpeta no puede estar vacío.";
  } else {
    if ($conn->query("INSERT INTO carpetas (id_usuario, nombre_carpeta) VALUES ($id_usuario, '$nombre')")) {
      $msg = "Carpeta '$nombre' creada correctamente.";
    } else {
      $error = "Error al crear la carpeta: " . $conn->error;
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
  $id_carpeta = intval($_POST['id_carpeta']);
  $nuevo_nombre = trim($_POST['nuevo_nombre']);

  if ($nuevo_nombre == "") {
    $error = "El nombre de la carpeta no puede estar vacío.";
  } else {
    if ($conn->query("UPDATE carpetas SET nombre_carpeta = '$nuevo_nombre' WHERE id_carpeta = $id_carpeta AND id_usuario = $id_usuario")) {
      $msg = "Carpeta actualizada correctamente.";
    } else {
      $error = "Error al actualizar la carpeta: " . $conn->error;
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
  $id_carpeta = intval($_POST['id_carpeta']);
  if ($conn->query("DELETE FROM carpetas WHERE id_carpeta = $id_carpeta AND id_usuario = $id_usuario")) {
    $msg = "Carpeta eliminada correctamente.";
  } else {
    $error = "Error al eliminar la carpeta: " . $conn->error;
  }
}

$res = $conn->query("SELECT * FROM carpetas WHERE id_usuario = $id_usuario ORDER BY fecha_creacion DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carpetas - SmartFileSync</title>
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
    <div class="w-full max-w-5xl bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-10 border border-gray-100">

      <div class="text-center mb-10">
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Carpetas personalizadas</h1>
        <p class="text-gray-600 mt-2">Organiza y gestiona tus carpetas privadas</p>
      </div>

      <?php if ($error): ?>
        <div class="mb-8 bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 flex items-start">
          <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
          <div>
            <p class="font-semibold">Error</p>
            <p class="text-sm"><?= htmlspecialchars($error) ?></p>
          </div>
        </div>
      <?php elseif ($msg): ?>
        <div class="mb-8 bg-green-50 text-green-700 p-4 rounded-lg border border-green-200 flex items-start">
          <i class="fas fa-check-circle mt-0.5 mr-3"></i>
          <div>
            <p class="font-semibold">Éxito</p>
            <p class="text-sm"><?= htmlspecialchars($msg) ?></p>
          </div>
        </div>
      <?php endif; ?>

      <form method="POST" class="flex flex-col sm:flex-row gap-4 mb-10">
        <div class="relative flex-1">
          <i class="fas fa-folder absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"></i>
          <input type="text" name="nombre" placeholder="Nombre de la carpeta" required
                 class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:ring-2 focus:ring-blue-500 transition">
        </div>
        <button type="submit" name="crear"
                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
          <i class="fas fa-plus"></i> Crear carpeta
        </button>
      </form>

      <?php if ($res->num_rows > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
          <?php while ($carpeta = $res->fetch_assoc()): ?>
            <div class="group block bg-gray-50/80 border border-gray-200 rounded-xl p-6 shadow hover:shadow-lg transition hover:-translate-y-1 hover:bg-white">

              <a href="ver_carpeta.php?id=<?= $carpeta['id_carpeta'] ?>" class="block">
                <div class="text-4xl text-blue-600 mb-3 group-hover:scale-110 transition"><i class="fas fa-folder"></i></div>
                <h3 class="text-lg font-semibold text-gray-800 truncate"><?= htmlspecialchars($carpeta['nombre_carpeta']) ?></h3>
                <p class="text-xs text-gray-500 mt-1">📅 <?= $carpeta['fecha_creacion'] ?></p>
              </a>

              <div class="flex gap-2 mt-4">
                <button type="button"
                        onclick="document.getElementById('edit-<?= $carpeta['id_carpeta'] ?>').classList.toggle('hidden')"
                        class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded text-xs flex items-center gap-1">
                  <i class="fas fa-edit"></i> Editar
                </button>

                <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta carpeta?');">
                  <input type="hidden" name="id_carpeta" value="<?= $carpeta['id_carpeta'] ?>">
                  <button type="submit" name="eliminar"
                          class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs flex items-center gap-1">
                    <i class="fas fa-trash"></i> Eliminar
                  </button>
                </form>
              </div>

              <form method="POST" id="edit-<?= $carpeta['id_carpeta'] ?>" class="hidden mt-3">
                <input type="hidden" name="id_carpeta" value="<?= $carpeta['id_carpeta'] ?>">
                <input type="text" name="nuevo_nombre" placeholder="Nuevo nombre"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm mb-2">
                <button type="submit" name="editar"
                        class="w-full px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm">
                  Guardar cambios
                </button>
              </form>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <p class="text-center text-gray-500 text-sm">No has creado carpetas aún.</p>
      <?php endif; ?>

    </div>
  </div>

</body>
</html>
