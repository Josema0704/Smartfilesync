<?php
session_start();
include 'config/db.php';
include 'funciones/log.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "Correo electrónico no válido.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            if (password_verify($password, $usuario['contraseña'])) {
                if ($usuario['estado'] === 'bloqueado') {
                    $error = "Tu cuenta está bloqueada. Contacta al administrador.";
                    registrar_log($conn, $usuario['nombre_completo'], 'Intento de inicio de sesión fallido - Cuenta bloqueada');
                } elseif ($usuario['verificado'] == 0) {
                    $error = "Debes confirmar tu correo antes de iniciar sesión. Revisa tu bandeja de entrada.";
                    registrar_log($conn, $usuario['nombre_completo'], 'Intento de inicio de sesión fallido - Cuenta no verificada');
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = $usuario;

                    registrar_log($conn, $usuario['nombre_completo'], 'Inició sesión');

                    switch ($usuario['tipo']) {
                        case 'superadmin':
                            header("Location: panel_superadmin.php");
                            break;
                        case 'admin':
                            header("Location: admin.php");
                            break;
                        default:
                            header("Location: dashboard.php");
                            break;
                    }
                    exit();
                }
            } else {
                $error = "Correo o contraseña incorrecta.";
            }
        } else {
            // Aquí también devolvemos el mismo mensaje para no dar pistas
            $error = "Correo o contraseña incorrecta.";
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
  <title>Iniciar sesión - SmartFileSync</title>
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
      <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-md mb-4">
        <i class="fas fa-cloud text-white text-2xl"></i>
      </div>
      <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">SmartFileSync</h1>
      <p class="text-gray-600 text-sm mt-2">Accede a tu cuenta para continuar</p>
    </div>

    <?php if (isset($error)): ?>
      <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 flex items-start">
        <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
        <div>
          <p class="font-medium">Error de autenticación</p>
          <p class="text-sm"><?= htmlspecialchars($error) ?></p>
        </div>
      </div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validarLogin()" class="space-y-6">
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Correo electrónico</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-envelope text-gray-400"></i>
          </div>
          <input type="email" name="correo" id="correo"
                 class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                 placeholder="usuario@ejemplo.com" required>
        </div>
      </div>

      <div>
        <label class="block mb-2 text-sm font-medium text-gray-700">Contraseña</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-lock text-gray-400"></i>
          </div>
          <input type="password" name="password" id="password"
                 class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                 placeholder="••••••••" required>
          <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
            <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
          </button>
        </div>
      </div>

      <div class="flex items-center justify-between text-sm">
        <div class="flex items-center">
          <input type="checkbox" id="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
          <label for="remember" class="ml-2 text-gray-600">Recordarme</label>
        </div>
        <a href="recuperar.php" class="text-blue-600 hover:text-blue-800 hover:underline">¿Olvidaste tu contraseña?</a>
      </div>

      <button type="submit"
              class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
        Iniciar sesión
      </button>
    </form>

    <div class="text-center mt-4">
      <a href="registro.php" 
         class="inline-block w-full py-2.5 border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
        Crear una cuenta nueva
      </a>
    </div>

  </div>

  <script>
    function validarLogin() {
      const correo = document.getElementById("correo").value.trim();
      const password = document.getElementById("password").value.trim();
      const correoRegex = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;

      if (correo === "" || password === "") {
        alert("Todos los campos son obligatorios.");
        return false;
      }
      if (!correoRegex.test(correo)) {
        alert("Correo electrónico no válido.");
        return false;
      }
      if (password.length < 6) {
        alert("La contraseña debe tener al menos 6 caracteres.");
        return false;
      }
      return true;
    }

    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const icon = this.querySelector('i');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    });
  </script>

</body>
</html>
