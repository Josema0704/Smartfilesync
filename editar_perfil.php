<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$id = $_SESSION['user']['id_usuario'];
$usuario = $_SESSION['user'];
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($nombre) || empty($correo)) {
        $error = "El nombre y el correo no pueden estar vacíos.";
    } elseif (!empty($password) && $password !== $confirm_password) {
        $error = "Las contraseñas no coinciden.";
    } elseif (!empty($password) && !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        $error = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.";
    } else {
        if (!empty($password)) {
            $passHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE usuarios SET nombre_completo = ?, correo = ?, contraseña = ? WHERE id_usuario = ?");
            $stmt->bind_param("sssi", $nombre, $correo, $passHash, $id);
        } else {
            $stmt = $conn->prepare("UPDATE usuarios SET nombre_completo = ?, correo = ? WHERE id_usuario = ?");
            $stmt->bind_param("ssi", $nombre, $correo, $id);
        }

        if ($stmt->execute()) {
            $_SESSION['user']['nombre_completo'] = $nombre;
            $_SESSION['user']['correo'] = $correo;
            $mensaje = "Perfil actualizado correctamente.";
        } else {
            $error = "Error al actualizar el perfil: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Mi Perfil - SmartFileSync</title>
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
        <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Mi Perfil</h1>
        <p class="text-gray-600 mt-2">Gestiona tu información personal y credenciales</p>
      </div>

      <?php if ($error): ?>
        <div class="mb-8 bg-red-50 text-red-700 p-4 rounded-lg border border-red-200 flex items-start">
          <i class="fas fa-exclamation-circle mt-0.5 mr-3"></i>
          <div>
            <p class="font-semibold">Error</p>
            <p class="text-sm"><?= htmlspecialchars($error) ?></p>
          </div>
        </div>
      <?php elseif ($mensaje): ?>
        <div class="mb-8 bg-green-50 text-green-700 p-4 rounded-lg border border-green-200 flex items-start">
          <i class="fas fa-check-circle mt-0.5 mr-3"></i>
          <div>
            <p class="font-semibold">Éxito</p>
            <p class="text-sm"><?= htmlspecialchars($mensaje) ?></p>
          </div>
        </div>
      <?php endif; ?>

      <div class="flex flex-col md:flex-row gap-10">

        <div class="md:w-1/3 flex flex-col items-center">
          <div class="relative mb-4">
            <div class="w-32 h-32 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white text-4xl font-bold">
              <?= strtoupper(substr($usuario['nombre_completo'], 0, 1)) ?>
            </div>
            <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg">
              <i class="fas fa-user-edit text-sm"></i>
            </div>
          </div>
        </div>

        <div class="md:w-2/3">
          <form method="POST" class="space-y-7" id="formPerfil">

            <div>
              <label class="block mb-2 text-sm font-medium text-gray-700">Nombre completo</label>
              <div class="relative">
                <i class="fas fa-user absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"></i>
                <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre_completo']) ?>"
                       class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="Tu nombre completo">
              </div>
            </div>

            <div>
              <label class="block mb-2 text-sm font-medium text-gray-700">Correo electrónico</label>
              <div class="relative">
                <i class="fas fa-envelope absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"></i>
                <input type="email" name="correo" value="<?= htmlspecialchars($usuario['correo']) ?>"
                       class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:ring-2 focus:ring-blue-500 transition"
                       placeholder="usuario@ejemplo.com">
              </div>
            </div>


            <div class="pt-4 border-t border-gray-100">
              <h3 class="text-lg font-semibold text-gray-800 mb-4">Cambiar contraseña</h3>

              <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Nueva contraseña</label>
                <div class="relative">
                  <i class="fas fa-lock absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"></i>
                  <input type="password" name="password" id="password"
                         class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:ring-2 focus:ring-blue-500 transition"
                         placeholder="••••••••">
                  <button type="button" onclick="togglePassword('password')" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500"><i class="fas fa-eye"></i></button>
                </div>
                <p class="text-xs text-gray-500 mt-2">Debe tener mínimo 8 caracteres, una mayúscula, una minúscula y un número.</p>
              </div>

              <div class="mt-4">
                <label class="block mb-2 text-sm font-medium text-gray-700">Confirmar nueva contraseña</label>
                <div class="relative">
                  <i class="fas fa-lock absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"></i>
                  <input type="password" name="confirm_password" id="confirm_password"
                         class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg bg-gray-50 text-sm focus:ring-2 focus:ring-blue-500 transition"
                         placeholder="••••••••">
                  <button type="button" onclick="togglePassword('confirm_password')" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500"><i class="fas fa-eye"></i></button>
                </div>
              </div>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
              <i class="fas fa-save"></i> Guardar cambios
            </button>

          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(id) {
      const input = document.getElementById(id);
      const icon = event.currentTarget.querySelector("i");
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }

    
    document.getElementById("formPerfil").addEventListener("submit", function(e) {
      const password = document.getElementById("password").value;
      const confirm = document.getElementById("confirm_password").value;

      if (password.length > 0) {
        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
        if (!regex.test(password)) {
          e.preventDefault();
          alert("❌ La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.");
          return;
        }
        if (password !== confirm) {
          e.preventDefault();
          alert("❌ Las contraseñas no coinciden.");
          return;
        }
      }
    });
  </script>
</body>
</html>
