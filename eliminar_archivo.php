<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['user']['id_usuario'];
$id_archivo = $_POST['id_archivo'] ?? null;
$ruta_local = $_POST['ruta_local'] ?? null;

if ($id_archivo && $ruta_local) {

    $verifica = $conn->prepare("SELECT * FROM archivos WHERE id_archivo = ? AND id_usuario = ?");
    $verifica->bind_param("ii", $id_archivo, $id_usuario);
    $verifica->execute();
    $res = $verifica->get_result();

    if ($res->num_rows > 0) {
        if (file_exists($ruta_local)) {
            unlink($ruta_local);
        }


        $delete = $conn->prepare("DELETE FROM archivos WHERE id_archivo = ?");
        $delete->bind_param("i", $id_archivo);
        $delete->execute();
    }
}

header("Location: dashboard.php");
exit();
