<?php
session_start();
include 'config/db.php';

// Verificar que el token esté en la URL
if (!isset($_GET['token'])) {
    die("Token no válido.");
}

$token = $_GET['token'];

// Buscar el token en la BD
$stmt = $conn->prepare("SELECT id_usuario, token_expira FROM usuarios WHERE token_recuperacion = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    die("Token inválido o ya usado.");
}

// Verificar expiración
if (strtotime($usuario['token_expira']) < time()) {
    die("El enlace ha expirado, solicita uno nuevo.");
}

// Procesar el cambio de contraseña
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva = password_hash($_POST['nueva'], PASSWORD_BCRYPT);

    $update = $conn->prepare("UPDATE usuarios SET contraseña = ?, token_recuperacion=NULL, token_expira=NULL WHERE id_usuario=?");
    $update->bind_param("si", $nueva, $usuario['id_usuario']);
    if ($update->execute()) {
        $msg = "✅ Contraseña restablecida correctamente. Ya puedes iniciar sesión.";
    } else {
        $msg = "❌ Error al actualizar la contraseña.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Restablecer Contraseña</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">🔑 Restablecer Contraseña</h2>
    <?php if ($msg): ?>
      <div class="p-3 mb-4 rounded text-center <?= str_contains($msg,'✅') ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
        <?= $msg ?>
      </div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-4">
        <label class="block text-gray-700 font-semibold mb-2">Nueva contraseña</label>
        <input type="password" name="nueva" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
      </div>
      <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700 transition">Restablecer</button>
    </form>
  </div>
</body>
</html>
