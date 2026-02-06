<?php
session_start();
include 'config/db.php';
include 'funciones/log.php';
include 'templates/correo_contraseña.php'; // función para enviar el correo con la plantilla

$msg = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = trim($_POST['correo'] ?? '');

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "Correo electrónico no válido.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();
            
            // Generar token único
            $token = bin2hex(random_bytes(32));
            $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Guardar en la BD
            $update = $conn->prepare("UPDATE usuarios SET token_recuperacion = ?, token_expira = ? WHERE id_usuario = ?");
            $update->bind_param("ssi", $token, $expira, $usuario['id_usuario']);
            $update->execute();

            // Link para restablecer
            $link = "http://smartfilesync.page.gd/restablecer.php?token=$token";

            // Enviar correo
            $asunto = "Recuperar contraseña - SmartFileSync";
            $cuerpo = plantillaCorreoRecuperacion($usuario['nombre_completo'], $link);
            enviarCorreo($correo, $asunto, $cuerpo);

            registrar_log($conn, $usuario['nombre_completo'], "Solicitó recuperación de contraseña");
            $msg = "Se ha enviado un enlace de recuperación a tu correo.";
        } else {
            $error = "No existe una cuenta con ese correo.";
        }

        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Recuperar contraseña - SmartFileSync</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex items-center justify-center text-gray-800 font-['Inter'] p-4">

  <div class="absolute top-6 left-6">
    <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium transition">
      <i class="fas fa-arrow-left mr-2"></i> Volver al panel
    </a>
  </div>

  <div class="w-full max-w-md bg-white/95 backdrop-blur-sm shadow-xl rounded-2xl p-8 border border-gray-100">
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl shadow-md mb-4">
        <i class="fas fa-key text-white text-2xl"></i>
      </div>
      <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Recuperar Contraseña</h1>
      <p class="text-gray-600 text-sm mt-2">Ingresa tu correo para recibir un enlace de recuperación</p>
    </div>

    <?php if ($msg): ?>
      <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-lg border border-green-200 flex items-start">
        <i class="fas fa-check-circle mt-0.5 mr-3"></i>
        <div>
          <p class="font-medium">¡Correo enviado!</p>
          <p class="text-sm"><?= htmlspecialchars($msg) ?></p>
        </div>
      </div>
    <?php elseif ($error): ?>
      <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 flex items-start">
        <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
        <div>
          <p class="font-medium">Error</p>
          <p class="text-sm"><?= htmlspecialchars($error) ?></p>
        </div>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Correo electrónico</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-envelope text-gray-400"></i>
          </div>
          <input type="email" name="correo" id="correo"
                 class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                 placeholder="usuario@ejemplo.com" required>
        </div>
      </div>

      <button type="submit"
              class="w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
        Enviar enlace de recuperación
      </button>
    </form>
  </div>

</body>
</html>
