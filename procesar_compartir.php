<?php
session_start();
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_SESSION['user']['id_usuario'];
    $id_archivo = intval($_POST['id_archivo']);
    $correo = $conn->real_escape_string($_POST['correo_destino']);


    $dest = $conn->query("SELECT id_usuario FROM usuarios WHERE correo = '$correo'");
    if ($dest->num_rows == 0) {
        die("❌ El correo no corresponde a ningún usuario.");
    }

    $id_destino = $dest->fetch_assoc()['id_usuario'];

    $ver = $conn->query("SELECT id_usuario FROM archivos WHERE id_archivo = $id_archivo AND id_usuario = $id_usuario");
    if ($ver->num_rows == 0) {
        die("❌ No tienes permiso para compartir este archivo.");
    }


    $conn->query("INSERT INTO archivos_compartidos (id_archivo, id_usuario_origen, id_usuario_destino, fecha_compartido)
                  VALUES ($id_archivo, $id_usuario, $id_destino, NOW())");

    echo "✅ Archivo compartido con éxito. <a href='dashboard.php'>Volver</a>";
}
?>
