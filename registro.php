<?php
include 'config/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre   = trim($_POST['nombre']);
    $correo   = trim($_POST['correo']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "⚠️ Las contraseñas no coinciden.";
    } else {
        $passHash = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $check->bind_param("s", $correo);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "⚠️ El correo electrónico ya está en uso. Intenta con otro.";
        } else {
            $token = bin2hex(random_bytes(32));

            $sql = $conn->prepare("INSERT INTO usuarios (nombre_completo, correo, contraseña, token, verificado) VALUES (?, ?, ?, ?, 0)");
            $sql->bind_param("ssss", $nombre, $correo, $passHash, $token);

            if ($sql->execute()) {
                $link = "https://smartfilesync.page.gd/verificar.php?token=$token";

                include 'templates/email_verificacion.php';
                $body = plantillaCorreoVerificacion($nombre, $link);

                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'smartfilesync@gmail.com';   
                    $mail->Password   = 'lvss tyix zrjm aeri';      
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    $mail->setFrom('no-reply@smartfilesync.com', 'SmartFileSync');
                    $mail->addAddress($correo, $nombre);

                    $mail->isHTML(true);
                    $mail->Subject = "Confirma tu cuenta en SmartFileSync";
                    $mail->Body    = $body;
                    $mail->AltBody = "Hola $nombre, confirma tu cuenta ingresando a este enlace: $link";

                    if ($mail->send()) { 
                        header("Location: esperando_verificacion.php");
                        exit();
                    } else {
                        $error = "❌ No se pudo enviar el correo de verificación.";
                    }
                } catch (Exception $e) {
                    $error = "❌ Error al enviar correo: {$mail->ErrorInfo}";
                }
            } else {
                $error = "❌ Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Registro - SmartFileSync</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex items-center justify-center text-gray-800 font-['Inter'] p-4">

  <div class="absolute top-6 left-6">
    <a href="index.php" class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium transition">
      <i class="fas fa-arrow-left mr-2"></i> Volver al panel
    </a>
  </div>

  <div class="w-full max-w-md bg-white/95 backdrop-blur-sm shadow-xl rounded-2xl p-8 border border-gray-100">
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-md mb-4">
        <i class="fas fa-user-plus text-white text-2xl"></i>
      </div>
      <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Crear Cuenta</h1>
      <p class="text-gray-600 text-sm mt-2">Únete a <span class="font-semibold">SmartFileSync</span> y organiza tus archivos fácilmente</p>
    </div>

    <?php if (isset($error)): ?>
      <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 flex items-start">
        <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
        <div>
          <p class="font-medium">Error en el registro</p>
          <p class="text-sm"><?= $error ?></p>
        </div>
      </div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validarRegistro()" class="space-y-6">
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Nombre completo</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
            <i class="fas fa-user"></i>
          </span>
          <input type="text" name="nombre" id="nombre" 
                 class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="Tu nombre completo">
        </div>
        <p id="nombreError" class="hidden text-xs text-red-500 mt-1"></p>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Correo electrónico</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
            <i class="fas fa-envelope"></i>
          </span>
          <input type="email" name="correo" id="correo" 
                 class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="usuario@ejemplo.com">
        </div>
        <p id="correoError" class="hidden text-xs text-red-500 mt-1"></p>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Contraseña</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
            <i class="fas fa-lock"></i>
          </span>
          <input type="password" name="password" id="password"
                 class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="••••••••">
          <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
            <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
          </button>
        </div>
        <p id="passwordError" class="hidden text-xs text-red-500 mt-1"></p>
        <p class="text-xs text-gray-500 mt-2">Debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.</p>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Confirmar contraseña</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
            <i class="fas fa-lock"></i>
          </span>
          <input type="password" name="confirm_password" id="confirm_password"
                 class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="••••••••">
          <button type="button" id="toggleConfirm" class="absolute inset-y-0 right-0 pr-3 flex items-center">
            <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
          </button>
        </div>
        <p id="confirmError" class="hidden text-xs text-red-500 mt-1"></p>
      </div>

      <div class="flex items-center">
        <input type="checkbox" id="terms" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
        <label for="terms" class="ml-2 block text-sm text-gray-600">
          Acepto los <a href="terminos.php" class="text-blue-600 hover:underline">términos y condiciones</a>
        </label>
      </div>

      <button type="submit"
              class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
        Crear cuenta
      </button>
    </form>

    <div class="relative my-6">
      <div class="absolute inset-0 flex items-center">
        <div class="w-full border-t border-gray-200"></div>
      </div>
      <div class="relative flex justify-center text-sm">
        <span class="px-2 bg-white text-gray-500">¿Ya tienes una cuenta?</span>
      </div>
    </div>

    <div class="text-center">
      <a href="login.php" class="inline-block w-full py-2.5 border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
        Iniciar sesión
      </a>
    </div>
  </div>

  <script>
    function validarRegistro() {
      const nombre   = document.getElementById("nombre").value.trim();
      const correo   = document.getElementById("correo").value.trim();
      const password = document.getElementById("password").value;
      const confirm  = document.getElementById("confirm_password").value;
      const terms    = document.getElementById("terms").checked;

      const nombreRegex   = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,}$/;
      const correoRegex   = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
      const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

      let isValid = true;

      function showError(id, msg) {
        const e = document.getElementById(id);
        e.textContent = msg;
        e.classList.remove("hidden");
      }

      document.getElementById("nombreError").classList.add("hidden");
      document.getElementById("correoError").classList.add("hidden");
      document.getElementById("passwordError").classList.add("hidden");
      document.getElementById("confirmError").classList.add("hidden");

      if (!nombreRegex.test(nombre)) {
        showError("nombreError", "Nombre inválido (mínimo 3 letras).");
        isValid = false;
      }
      if (!correoRegex.test(correo)) {
        showError("correoError", "Correo electrónico no válido.");
        isValid = false;
      }
      if (!passwordRegex.test(password)) {
        showError("passwordError", "La contraseña no cumple los requisitos.");
        isValid = false;
      }
      if (password !== confirm) {
        showError("confirmError", "Las contraseñas no coinciden.");
        isValid = false;
      }
      if (!terms) {
        alert("Debes aceptar los términos y condiciones.");
        isValid = false;
      }

      return isValid;
    }

    document.getElementById("togglePassword").addEventListener("click", function() {
      const input = document.getElementById("password");
      const icon = this.querySelector("i");
      input.type = input.type === "password" ? "text" : "password";
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });

    document.getElementById("toggleConfirm").addEventListener("click", function() {
      const input = document.getElementById("confirm_password");
      const icon = this.querySelector("i");
      input.type = input.type === "password" ? "text" : "password";
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });
  </script>

</body>
</html>
