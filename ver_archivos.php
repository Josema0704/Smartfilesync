<?php 
session_start();
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['user']['id_usuario'];
$categoria = $_GET['cat'] ?? 'Todos';
$condicion = ($categoria != 'Todos') ? "AND categoria = '$categoria'" : '';
$sql = "SELECT * FROM archivos WHERE id_usuario = $id_usuario $condicion ORDER BY fecha_subida DESC";
$res = $conn->query($sql);

function obtener_icono($archivo) {
    $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
    return match($ext) {
        'jpg', 'jpeg', 'png', 'webp', 'gif' => "<img src='$archivo' class='h-40 w-full object-cover rounded-lg shadow-sm' alt='Imagen'>",
        'mp3', 'wav', 'ogg' => "<div class='text-5xl text-blue-400'>🎵</div>",
        'mp4', 'mov', 'avi' => "<div class='text-5xl text-purple-400'>🎥</div>",
        'pdf', 'doc', 'docx', 'ppt', 'xls', 'txt' => "<div class='text-5xl text-red-400'>📄</div>",
        default => "<div class='text-5xl text-gray-400'>📦</div>"
    };
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Archivos - <?= htmlspecialchars($categoria) ?></title>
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

  <main class="max-w-7xl mx-auto px-6 py-16">
    <div class="text-center mb-12">
      <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
        Archivos de tipo: <?= htmlspecialchars($categoria) ?>
      </h1>
      <p class="text-gray-600 mt-2">Explora, descarga, comparte o elimina tus archivos</p>
    </div>

    <?php if ($res->num_rows > 0): ?>
      <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        <?php while ($a = $res->fetch_assoc()): ?>
          <div class="bg-white/95 backdrop-blur-md border border-gray-100 rounded-xl p-5 shadow-md hover:shadow-lg transition flex flex-col">

            <div class="mb-3 flex justify-center">
              <?= obtener_icono($a['ruta_local']) ?>
            </div>

            <p class="text-sm font-semibold text-gray-900 truncate"><?= htmlspecialchars($a['nombre_archivo']) ?></p>
            <p class="text-xs text-gray-500 mt-1"><?= strtoupper($a['tipo_archivo']) ?> · <?= $a['fecha_subida'] ?></p>

            <div class="mt-4 flex gap-2 justify-between">
              <a href="ver_archivo.php?id_archivo=<?= $a['id_archivo'] ?>" 
                 class="flex-1 inline-flex items-center justify-center gap-1 px-2 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition text-xs">
                <i class="fas fa-eye"></i> Ver
              </a>
              <a href="<?= $a['ruta_local'] ?>" download
                 class="flex-1 inline-flex items-center justify-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-md hover:bg-green-200 transition text-xs">
                <i class="fas fa-download"></i> Descargar
              </a>
              <button onclick="abrirModal(<?= $a['id_archivo'] ?>)" 
                 class="flex-1 inline-flex items-center justify-center gap-1 px-2 py-1 bg-indigo-100 text-indigo-700 rounded-md hover:bg-indigo-200 transition text-xs">
                <i class="fas fa-share-alt"></i> Compartir
              </button>
            </div>

            <form method="POST" action="eliminar_archivo.php" 
                  onsubmit="return confirm('¿Estás seguro de que deseas eliminar este archivo?');" 
                  class="mt-2">
              <input type="hidden" name="id_archivo" value="<?= $a['id_archivo'] ?>">
              <input type="hidden" name="ruta_local" value="<?= $a['ruta_local'] ?>">
              <button type="submit" 
                      class="w-full inline-flex items-center justify-center gap-1 px-2 py-1 bg-red-50 text-red-600 rounded-md hover:bg-red-100 transition text-xs">
                <i class="fas fa-trash"></i> Eliminar
              </button>
            </form>

          </div>
        <?php endwhile; ?>
      </section>
    <?php else: ?>
      <section class="text-center mt-20">
        <i class="fas fa-folder-open text-5xl text-gray-400 mb-4"></i>
        <p class="text-lg text-gray-600">No hay archivos en esta categoría.</p>
        <p class="text-sm text-gray-400 mt-2">Puedes subir nuevos archivos desde el panel principal.</p>
      </section>
    <?php endif; ?>
  </main>

  <div id="modalCompartir" class="fixed inset-0 bg-black/40 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
      <h2 class="text-lg font-semibold text-gray-800 mb-3">Compartir archivo</h2>
      <form method="POST" action="compartir_archivo.php" class="space-y-4">
        <input type="hidden" name="id_archivo" id="archivoId">
        <div>
          <label class="block text-xs text-gray-600 mb-1">Correo del destinatario</label>
          <input type="email" name="correo_destino" required placeholder="ejemplo@correo.com"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="cerrarModal()" 
            class="px-3 py-1 text-sm text-gray-600 border rounded-md hover:bg-gray-100">Cancelar</button>
          <button type="submit" 
            class="px-3 py-1 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">Compartir</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function abrirModal(idArchivo) {
      document.getElementById("archivoId").value = idArchivo;
      document.getElementById("modalCompartir").classList.remove("hidden");
    }
    function cerrarModal() {
      document.getElementById("modalCompartir").classList.add("hidden");
    }
  </script>
</body>
</html>
