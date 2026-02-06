<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['tipo'] !== 'superadmin') {
    header("Location: index.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "smartfilesync"; 

if (isset($_GET['respaldar'])) {
    $filename = "respaldo_" . date("Y-m-d_H-i-s") . ".sql";
    $zipname = "respaldo_" . date("Y-m-d_H-i-s") . ".zip";

    $command = "mysqldump --user=$user --password=$pass --host=$host $dbname > $filename";
    system($command);

    $zip = new ZipArchive();
    if ($zip->open($zipname, ZipArchive::CREATE) === TRUE) {
        $zip->addFile($filename);
        $zip->close();
        unlink($filename); 

        header('Content-Type: application/zip');
        header("Content-Disposition: attachment; filename=$zipname");
        header('Content-Length: ' . filesize($zipname));
        readfile($zipname);
        unlink($zipname);
        exit();
    } else {
        $error = "Error al crear el archivo ZIP.";
    }
}

$superadmin = $_SESSION['user']['nombre_completo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Respaldo - SuperAdmin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex flex-col font-['Inter']">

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

  <main class="flex-1 max-w-3xl mx-auto px-6 py-12 space-y-10">
    <section class="text-center">
      <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-3">
        📦 Respaldo de Base de Datos
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Genera un respaldo completo de la base de datos en formato <strong>.zip</strong> con un archivo <strong>.sql</strong> dentro.
      </p>
    </section>

    <section class="bg-white/80 backdrop-blur-md border border-gray-200 shadow-lg rounded-2xl p-8">
      <?php if (isset($error)): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 text-sm border border-red-200 flex items-center gap-2">
          <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
        </div>
      <?php endif; ?>

      <form method="GET" class="flex flex-col items-center gap-6">
        <input type="hidden" name="respaldar" value="1" />
        <button type="submit"
          class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl shadow-md hover:from-blue-700 hover:to-indigo-700 transition flex items-center gap-2">
          <i class="fas fa-database"></i> Generar Respaldo
        </button>
      </form>
    </section>
  </main>

  <footer class="bg-white/90 backdrop-blur-sm border-t mt-20">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
      &copy; <?= date("Y") ?> <strong>SmartFileSync</strong> | Panel Superadmin
    </div>
  </footer>

</body>
</html>
