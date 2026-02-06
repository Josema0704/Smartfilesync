<?php
// Plantilla de correo para verificación de cuenta con diseño llamativo y moderno
function plantillaCorreoVerificacion($nombre, $link) {
    return "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Verificación de cuenta</title>
    </head>
    <body style='margin:0;padding:0;background:#eef2ff;font-family:Arial,Helvetica,sans-serif;color:#333;'>
        <table width='100%' cellpadding='0' cellspacing='0' style='background:#eef2ff;padding:40px 0;'>
            <tr>
                <td align='center'>
                    <table width='600' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,0.1);'>
                        <!-- Header -->
                        <tr>
                            <td align='center' style='background:linear-gradient(90deg,#4f46e5,#9333ea);padding:40px;'>
                                <img src='https://img.icons8.com/ios-filled/80/ffffff/cloud.png' width='60' height='60' alt='Logo' style='margin-bottom:10px;'/>
                                <h1 style='margin:0;font-size:24px;color:#fff;font-weight:bold;font-family:sans-serif;'>SmartFileSync</h1>
                                <p style='margin:5px 0 0;color:#e0e7ff;font-size:14px;'>Gestión y sincronización inteligente de archivos</p>
                            </td>
                        </tr>
                        <!-- Body -->
                        <tr>
                            <td style='padding:40px 30px;text-align:left;'>
                                <h2 style='color:#111827;margin-top:0;font-size:22px;'>Hola $nombre 👋</h2>
                                <p style='font-size:15px;line-height:1.6;color:#374151;margin:15px 0;'>
                                    ¡Gracias por unirte a <b>SmartFileSync</b>!  
                                    Para completar tu registro, confirma tu cuenta dando clic en el siguiente botón:
                                </p>
                                <p style='text-align:center;margin:35px 0;'>
                                    <a href='$link' style='display:inline-block;padding:14px 28px;background:linear-gradient(90deg,#4f46e5,#9333ea);color:#fff;
                                        text-decoration:none;font-weight:bold;border-radius:10px;font-size:15px;box-shadow:0 4px 8px rgba(0,0,0,0.15);'>
                                        🚀 Confirmar mi Cuenta
                                    </a>
                                </p>
                                <p style='font-size:14px;color:#6b7280;line-height:1.5;'>
                                    Si no solicitaste esta cuenta, ignora este correo.  
                                    Este enlace caducará por motivos de seguridad.
                                </p>
                            </td>
                        </tr>
                        <!-- Footer -->
                        <tr>
                            <td style='background:#f9fafb;padding:20px;text-align:center;font-size:12px;color:#6b7280;'>
                                <p style='margin:0;'>© ".date("Y")." <b>SmartFileSync</b>. Todos los derechos reservados.</p>
                                <p style='margin:5px 0 0;'>
                                    <a href='#' style='color:#4f46e5;text-decoration:none;'>Política de Privacidad</a> • 
                                    <a href='#' style='color:#4f46e5;text-decoration:none;'>Ayuda</a>
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>
    ";
}
?>
