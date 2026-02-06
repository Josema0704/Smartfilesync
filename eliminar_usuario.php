<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['tipo'] !== 'superadmin') {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$id_usuario = intval($_GET['id']);
$id_actual  = $_SESSION['user']['id_usuario'];

$stmt = $conn->prepare("SELECT tipo FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Usuario no encontrado.");
}

$usuario = $result->fetch_assoc();

if ($id_usuario === $id_actual) {
    die("⚠️ No puedes eliminar tu propia cuenta de superadmin.");
}

if ($usuario['tipo'] === 'superadmin') {
    $res = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'superadmin'");
    $row = $res->fetch_assoc();
    if ($row['total'] <= 1) {
        die("⚠️ No se puede eliminar el último superadmin del sistema.");
    }
}

$delete = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
$delete->bind_param("i", $id_usuario);
$delete->execute();

header("Location: gestionar_usuarios.php?msg=Usuario eliminado");
exit();
?>
