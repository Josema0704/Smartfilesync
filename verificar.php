<?php
include 'config/db.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE token = ? AND verificado = 0 LIMIT 1");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();
        $id = $usuario['id_usuario'];

        // Activar usuario
        $update = $conn->prepare("UPDATE usuarios SET verificado = 1, token = NULL WHERE id_usuario = ?");
        $update->bind_param("i", $id);
        $update->execute();

        header("Location: confirmacion.php?verificado=1");
        exit();
    } else {
        echo "❌ Token inválido o ya utilizado.";
    }
} else {
    echo "❌ Token no proporcionado.";
}
