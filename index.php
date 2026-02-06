<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SmartFileSync - Tu gestor de archivos</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 text-gray-800 font-['Inter']">

  <header class="bg-white/90 backdrop-blur-sm shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">SmartFileSync</h1>

      <div class="hidden md:flex space-x-4">
        <a href="login.php" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg hover:shadow-xl transition-all duration-300">Iniciar sesión</a>
        <a href="registro.php" class="px-4 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition-all duration-300">Registrarse</a>
      </div>

      <button id="menu-btn" class="md:hidden text-gray-600 text-2xl">
        <i class="fas fa-bars"></i>
      </button>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white shadow-md">
      <nav class="flex flex-col p-4 space-y-2">
        <hr>
        <a href="login.php" class="text-blue-600 font-semibold">Iniciar sesión</a>
        <a href="registro.php" class="text-blue-600 font-semibold">Registrarse</a>
      </nav>
    </div>
  </header>

  <section class="relative text-center py-28 px-4 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white overflow-hidden">
    <div class="max-w-4xl mx-auto relative z-10">
      <h2 class="text-5xl font-extrabold mb-6 animate-fade-in">Organiza y sincroniza tus archivos con facilidad</h2>
      <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto animate-fade-in delay-200">
        SmartFileSync es tu plataforma inteligente para gestionar, clasificar y acceder a tus archivos desde cualquier lugar.
      </p>
      <a href="registro.php" class="inline-block px-8 py-4 bg-white text-blue-600 font-semibold rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-1 hover:scale-105 transition-all duration-300">Crea tu cuenta gratis</a>
    </div>
  </section>

  <section id="features" class="max-w-7xl mx-auto py-20 px-6 grid md:grid-cols-3 gap-10 text-center">
    <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition transform hover:-translate-y-2 border border-blue-100">
      <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-2xl mb-6 text-blue-600 text-3xl">
        <i class="fas fa-cloud"></i>
      </div>
      <h3 class="text-xl font-semibold mb-3">Almacenamiento en la nube</h3>
      <p class="text-gray-600">Guarda tus archivos de forma segura y accede a ellos desde cualquier dispositivo.</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition transform hover:-translate-y-2 border border-indigo-100">
      <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-100 rounded-2xl mb-6 text-indigo-600 text-3xl">
        <i class="fas fa-folder-tree"></i>
      </div>
      <h3 class="text-xl font-semibold mb-3">Carpetas inteligentes</h3>
      <p class="text-gray-600">Organiza automáticamente tus archivos por tipo o crea tus propias carpetas.</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition transform hover:-translate-y-2 border border-purple-100">
      <div class="inline-flex items-center justify-center w-20 h-20 bg-purple-100 rounded-2xl mb-6 text-purple-600 text-3xl">
        <i class="fas fa-lock"></i>
      </div>
      <h3 class="text-xl font-semibold mb-3">Privacidad y seguridad</h3>
      <p class="text-gray-600">Protege tus archivos con contraseña y encriptación avanzada.</p>
    </div>
  </section>

  <section id="about" class="bg-gradient-to-r from-blue-50 to-indigo-50 py-20 px-6 text-center">
    <div class="max-w-3xl mx-auto">
      <h2 class="text-4xl font-bold mb-8 text-gray-800">¿Por qué elegir SmartFileSync?</h2>
      <p class="text-gray-700 mb-6 leading-relaxed">
        SmartFileSync es más que un gestor de archivos: es tu asistente digital que te permite organizar, compartir y mantener tus archivos seguros.
      </p>
      <p class="text-gray-700 leading-relaxed">
        Con nuestro sistema inteligente, puedes automatizar la clasificación, controlar accesos y mantener todo sincronizado en tiempo real.
      </p>
    </div>
  </section>

  <section class="py-20 px-6 text-center bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white relative">
    <div class="max-w-3xl mx-auto">
      <h3 class="text-3xl font-bold mb-6">Empieza a organizar tus archivos hoy</h3>
      <p class="text-blue-100 mb-8">Únete a miles de usuarios que ya confían en SmartFileSync.</p>
      <a href="registro.php" class="inline-block px-8 py-4 bg-white text-blue-600 font-semibold rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-1 hover:scale-105 transition">Crear mi cuenta gratuita</a>
    </div>
  </section>

  <footer id="contact" class="bg-white border-t mt-16">
  <div class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-4 gap-8">
    
    <div>
      <h3 class="font-bold text-gray-800 mb-4 text-lg">SmartFileSync</h3>
      <p class="text-gray-600">Tu gestor de archivos seguro y eficiente.</p>
    </div>
    
    <div>
      <h3 class="font-bold text-gray-800 mb-4 text-lg">Enlaces rápidos</h3>
      <ul class="text-gray-600 space-y-2">
        <li><a href="registro.php" class="hover:text-blue-600">Registrarse</a></li>
        <li><a href="login.php" class="hover:text-blue-600">Iniciar sesión</a></li>
        <li><a href="#features" class="hover:text-blue-600">Características</a></li>
      </ul>
    </div>
    
    <div>
      <h3 class="font-bold text-gray-800 mb-4 text-lg">Contacto</h3>
      <p class="text-gray-600">
        📧 <a href="mailto:smartfilesync@gmail.com" class="hover:text-blue-600">smartfilesync@gmail.com</a>
      </p>
    </div>
    
    <div>
      <h3 class="font-bold text-gray-800 mb-4 text-lg">Síguenos</h3>
      <div class="flex space-x-4">
        <a href="https://www.facebook.com/profile.php?id=61581705059856" class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-600 text-white hover:scale-110 transition"><i class="fab fa-facebook-f"></i></a>
        <a href="https://x.com/Smartfilesync" class="w-10 h-10 flex items-center justify-center rounded-full bg-black text-white hover:scale-110 transition"><i class="fab fa-x-twitter"></i></a>
        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-700 text-white hover:scale-110 transition"><i class="fab fa-linkedin-in"></i></a>
        <a href="https://www.instagram.com/smartfilesync/" class="w-10 h-10 flex items-center justify-center rounded-full bg-pink-500 text-white hover:scale-110 transition"><i class="fab fa-instagram"></i></a>
      </div>
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500 border-t">
    &copy; <?= date("Y") ?> SmartFileSync. Todos los derechos reservados.
  </div>
</footer>

<script>
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
  });
</script>

<style>
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-fade-in { animation: fadeIn 1s ease forwards; }
  .animate-fade-in.delay-200 { animation-delay: 0.2s; }
</style>

</body>
</html>
