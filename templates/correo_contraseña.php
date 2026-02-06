<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php'; // si usas Composer para PHPMailer

// Función genérica para enviar correos
function enviarCorreo($destinatario, $asunto, $cuerpoHtml) {
    $mail = new PHPMailer(true);

    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';   // servidor SMTP
        $mail->SMTPAuth   = true;
        $mail->Username   = 'smartfilesync@gmail.com'; // tu correo
        $mail->Password   = 'lvss tyix zrjm aeri'; // tu contraseña de aplicación (no la normal de Gmail)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Remitente
        $mail->setFrom('tu_correo@gmail.com', 'SmartFileSync');
        // Destinatario
        $mail->addAddress($destinatario);

        // Contenido
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $cuerpoHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Error al enviar correo: {$mail->ErrorInfo}");
        return false;
    }
}

// Plantilla para recuperación de contraseña
function plantillaCorreoRecuperacion($nombre, $link) {
    return "
    <html>
    <body style='font-family: Arial, sans-serif; background:#f3f4f6; padding:20px;'>
      <table style='max-width:600px;margin:auto;background:#fff;padding:20px;border-radius:10px;'>
        <tr>
          <td style='text-align:center;background:linear-gradient(90deg,#9333ea,#ec4899);color:#fff;padding:20px;border-radius:10px 10px 0 0;'>
            <h1>SmartFileSync</h1>
          </td>
        </tr>
        <tr>
          <td style='padding:20px;'>
            <h2>Hola $nombre 👋</h2>
            <p>Hemos recibido una solicitud para restablecer tu contraseña.</p>
            <p>Haz clic en el siguiente botón para continuar:</p>
            <p style='text-align:center;'>
              <a href='$link' style='background:#9333ea;color:#fff;padding:12px 20px;border-radius:6px;text-decoration:none;font-weight:bold;'>🔑 Restablecer Contraseña</a>
            </p>
            <p style='color:#666;font-size:14px;'>Si no solicitaste este cambio, ignora este correo.</p>
          </td>
        </tr>
        <tr>
          <td style='text-align:center;color:#999;font-size:12px;padding:10px;'>
            © ".date("Y")." SmartFileSync. Todos los derechos reservados.
          </td>
        </tr>
      </table>
    </body>
    </html>
    ";
}
