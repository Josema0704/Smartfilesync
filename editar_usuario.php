<?php
session_start();

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['tipo'], ['admin', 'superadmin'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "Usuario no encontrado.";
    exit();
}

$usuario = $res->fetch_assoc();

$volverA = ($_SESSION['user']['tipo'] === 'superadmin') ? 'gestionar_usuarios.php' : 'gestionar_usu.php';
$nombreSesion = $_SESSION['user']['nombre_completo'];

if ($_SESSION['user']['tipo'] !== 'superadmin' && $usuario['tipo'] === 'superadmin') {
    echo "⚠️ No tienes permisos para editar al superadmin.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);

    if (empty($nombre) || empty($correo)) {
        $error = "⚠️ Todos los campos son obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "⚠️ El correo no es válido.";
    } else {
        if ($usuario['tipo'] === 'superadmin') {
            $estado = $usuario['estado']; 
            $rol = "superadmin";          
        } else {
            $estado = $_POST['estado'];
            $rol = $_POST['rol'];

            if ($rol === 'superadmin') {
                $check = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'superadmin'");
                $row = $check->fetch_assoc();
                if ($row['total'] >= 1) {
                    $error = "⚠️ Ya existe un superadmin en el sistema.";
                }
            }
        }
    }

    if (!isset($error)) {
        $stmt = $conn->prepare("UPDATE usuarios SET nombre_completo = ?, correo = ?, estado = ?, tipo = ? WHERE id_usuario = ?");
        $stmt->bind_param("ssssi", $nombre, $correo, $estado, $rol, $id);
        $stmt->execute();

        header("Location: $volverA?msg=actualizado");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario - SmartFileSync</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex flex-col font-['Inter']">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-md shadow-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-extrabold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
        SmartFileSync | <?= ucfirst($_SESSION['user']['tipo']) ?>
      </h1>
      <div class="flex items-center gap-5">
        <div class="flex items-center gap-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-full py-1 px-4 shadow-sm">
          <div class="w-9 h-9 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center text-white font-semibold shadow">
            <?= strtoupper(substr($nombreSesion, 0, 1)) ?>
          </div>
          <p class="text-sm text-gray-700">
            Hola, <strong><?= $nombreSesion ?></strong>
          </p>
        </div>
        <a href="<?= $volverA ?>" 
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
  <main class="flex-1 max-w-4xl mx-auto px-6 py-12 space-y-10">

    <!-- Encabezado -->
    <section class="text-center">
      <h2 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-3">
        ✏️ Editar Usuario
      </h2>
      <p class="text-gray-600 max-w-2xl mx-auto text-lg">
        Modifica la información del usuario de manera segura y guarda los cambios.
      </p>
    </section>

    <!-- Formulario -->
    <section class="bg-white/80 backdrop-blur-md border border-gray-200 shadow-lg rounded-2xl p-8">
      <?php if (isset($error)): ?>
        <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-700 border border-red-200 flex items-center gap-2">
          <i class="fas fa-exclamation-circle"></i> <?= $error ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-6">
        <div>
          <label class="block text-sm font-semibold mb-1">Nombre completo</label>
          <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre_completo']) ?>"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-300">
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Correo electrónico</label>
          <input type="email" name="correo" value="<?= htmlspecialchars($usuario['correo']) ?>"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-300">
        </div>

        <?php if ($usuario['tipo'] === 'superadmin'): ?>
          <p class="text-sm text-gray-700 bg-yellow-50 border border-yellow-200 p-3 rounded-lg">
            ⚠️ No puedes cambiar el rol ni el estado de un superadmin.
          </p>
          <input type="hidden" name="estado" value="<?= htmlspecialchars($usuario['estado']) ?>">
          <input type="hidden" name="rol" value="superadmin">
        <?php else: ?>
          <div>
            <label class="block text-sm font-semibold mb-1">Estado</label>
            <select name="estado" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-300">
              <option value="activo" <?= $usuario['estado'] === 'activo' ? 'selected' : '' ?>>Activo</option>
              <option value="bloqueado" <?= $usuario['estado'] === 'bloqueado' ? 'selected' : '' ?>>Bloqueado</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-semibold mb-1">Rol</label>
            <select name="rol" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-300">
              <option value="usuario" <?= $usuario['tipo'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
              <option value="admin" <?= $usuario['tipo'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
          </div>
        <?php endif; ?>

        <div class="flex justify-end gap-3 pt-6">
          <a href="<?= $volverA ?>" 
             class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
            Cancelar
          </a>
          <button type="submit" 
                  class="px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg shadow hover:shadow-lg transition font-semibold">
            <i class="fas fa-save"></i> Guardar cambios
          </button>
        </div>
      </form>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-white/90 backdrop-blur-sm border-t mt-20">
    <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
      &copy; <?= date("Y") ?> <strong>SmartFileSync</strong> | Panel <?= ucfirst($_SESSION['user']['tipo']) ?>
    </div>
  </footer>

</body>
</html>
