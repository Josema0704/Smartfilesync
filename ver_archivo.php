<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user']) || !isset($_GET['id_archivo'])) {
    die("⚠️ Acceso denegado o parámetro faltante.");
}

$id_usuario = $_SESSION['user']['id_usuario'];
$id_archivo = intval($_GET['id_archivo']);
$dispositivo = $conn->real_escape_string($_SERVER['HTTP_USER_AGENT']);

$sql = "
    SELECT a.ruta_local
    FROM archivos a
    LEFT JOIN archivos_compartidos ac ON a.id_archivo = ac.id_archivo
    WHERE a.id_archivo = $id_archivo
    AND (a.id_usuario = $id_usuario OR ac.id_usuario_destino = $id_usuario)
";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    $archivo = $res->fetch_assoc();
    $ruta = $archivo['ruta_local'];

    $insert = $conn->query("
        INSERT INTO historial_accesos (id_usuario, id_archivo, dispositivo, fecha_acceso)
        VALUES ($id_usuario, $id_archivo, '$dispositivo', NOW())
    ");

    if (!$insert) {
        die("❌ Error al guardar historial: " . $conn->error);
    }

    header("Location: $ruta");
    exit();
} else {
    die("❌ Archivo no encontrado o no autorizado.");
}
?>
