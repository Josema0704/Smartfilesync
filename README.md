# 📂 SmartFileSync

SmartFileSync es una aplicación web para la gestión inteligente de archivos en la nube.  
Permite a los usuarios subir, organizar, clasificar y compartir documentos de forma sencilla y segura.

---

## 🚀 Características principales

- 🔐 **Registro e inicio de sesión** con verificación por correo  
- 📤 **Subida de archivos** desde el navegador  
- 🧠 **Clasificación automática por tipo** (Imagen, Documento, Video, etc.)  
- 📁 **Creación de carpetas personalizadas**  
- 📩 **Compartir archivos con otros usuarios registrados**  
- 👁️ **Visualización y descarga de documentos**  
- 🛠️ Panel de administración  
- 📜 Registro de acciones del sistema (logs)

---

## 🛠 Tecnologías utilizadas

- **Backend:** PHP  
- **Base de datos:** MySQL / MariaDB  
- **Frontend:** HTML, CSS, JavaScript  
- **Servidor local:** XAMPP  
- **Gestión de dependencias:** Composer  
- **Envío de correos:** PHPMailer  
- **Control de versiones:** Git y GitHub  

---

## 📦 Instalación

Sigue estos pasos para ejecutar el proyecto en tu entorno local:

### 1. Clonar el repositorio

```bash
git clone https://github.com/tuusuario/Smartfilesync.git
2. Copiar el proyecto a tu servidor local
Coloca la carpeta del proyecto dentro de:

xampp/htdocs/
3. Crear la base de datos
Abre phpMyAdmin

Crea una nueva base de datos llamada:

smartfilesync
4. Importar la base de datos
Dentro del proyecto se encuentra:

database/smartfilesync.sql
Importa ese archivo en phpMyAdmin.

5. Configurar conexión a la base de datos
Edita el archivo:

config/db.php
Y configura tus credenciales locales:

$host = "localhost";
$user = "root";
$password = "";
$dbname = "smartfilesync";
6. Ejecutar el proyecto
En tu navegador abre:

http://localhost/smartfilesync
👤 Roles del sistema
Usuario:

Subir archivos

Organizarlos

Compartirlos

Visualizarlos y descargarlos

Administrador:

Gestionar usuarios

Revisar registros

Administrar contenido

Superadmin:

Control total del sistema

📂 Estructura del proyecto
smartfilesync/
│── config/
│── funciones/
│── templates/
│── uploads/
│── vendor/
│── database/
│── index.php
│── login.php
│── registro.php
│── dashboard.php
│── README.md
📌 Próximas mejoras
Integración con Google Drive

Sistema de notificaciones

Búsqueda avanzada de archivos

Mejoras en seguridad y rendimiento

🤝 Contribuciones
Las contribuciones son bienvenidas.
Si deseas mejorar el proyecto:

Haz un fork

Crea una nueva rama

Realiza tus cambios

Envía un Pull Request

📄 Licencia
Este proyecto es de uso académico y demostrativo.

👨‍💻 Autor
Jose Manuel Sons
Proyecto personal desarrollado como práctica profesional.


