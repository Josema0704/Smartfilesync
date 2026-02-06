<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Términos y Condiciones - SmartFileSync</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 via-white to-gray-100 min-h-screen font-['Inter'] text-gray-800">

  <!-- Header -->
  <header class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 px-6 shadow-md flex justify-between items-center">
    <h1 class="text-lg font-semibold">SmartFileSync</h1>
    <a href="registro.php" class="text-sm bg-white/20 px-3 py-1.5 rounded-lg hover:bg-white/30 transition">
      <i class="fas fa-arrow-left mr-1"></i> Volver
    </a>
  </header>

  <!-- Main -->
  <main class="max-w-4xl mx-auto px-6 py-10 bg-white shadow-lg rounded-2xl mt-8 border border-gray-200">
    <h2 class="text-2xl font-bold text-blue-600 mb-6">Términos y Condiciones de Uso</h2>

    <div class="space-y-6 text-sm leading-relaxed text-gray-700">
      <p>
        Bienvenido a <strong>SmartFileSync</strong>. Al registrarse y utilizar nuestra plataforma, usted acepta los siguientes términos y condiciones.
      </p>

      <h3 class="font-semibold text-lg text-indigo-600">1. Uso del Servicio</h3>
      <p>
        SmartFileSync proporciona un sistema de gestión y sincronización de archivos. El usuario se compromete a utilizarlo únicamente para fines legales y a no almacenar, compartir o distribuir contenido que infrinja derechos de autor o normativas vigentes.
      </p>

      <h3 class="font-semibold text-lg text-indigo-600">2. Privacidad y Seguridad</h3>
      <p>
        Protegemos la información personal y los archivos almacenados en nuestra plataforma. Sin embargo, el usuario es responsable de mantener segura su contraseña y credenciales de acceso.
      </p>

      <h3 class="font-semibold text-lg text-indigo-600">3. Responsabilidades del Usuario</h3>
      <p>
        El usuario será responsable de los archivos que cargue y comparta. SmartFileSync no se hace responsable de daños ocasionados por un uso indebido de la plataforma.
      </p>

      <h3 class="font-semibold text-lg text-indigo-600">4. Limitación de Responsabilidad</h3>
      <p>
        SmartFileSync no garantiza la disponibilidad continua del servicio y se reserva el derecho de realizar mantenimientos que puedan afectar temporalmente la plataforma.
      </p>

      <h3 class="font-semibold text-lg text-indigo-600">5. Modificaciones</h3>
      <p>
        Nos reservamos el derecho de actualizar estos términos en cualquier momento. Se notificará a los usuarios mediante el panel principal o correo electrónico.
      </p>
    </div>

    <div class="mt-10 text-center">
      <a href="registro.php" class="inline-block px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg shadow hover:opacity-90 transition">
        Acepto los Términos y Condiciones
      </a>
    </div>
  </main>

  <!-- Footer -->
  <footer class="text-center text-xs text-gray-500 py-6 mt-8">
    &copy; <?= date("Y") ?> SmartFileSync. Todos los derechos reservados.
  </footer>
</body>
</html>
