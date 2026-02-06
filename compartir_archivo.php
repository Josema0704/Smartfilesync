<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    die("⚠️ Acceso denegado.");
}

if (empty($_POST['id_archivo']) || empty($_POST['correo_destino'])) {
    die("⚠️ Datos incompletos.");
}

$id_usuario_origen = $_SESSION['user']['id_usuario'];
$id_archivo = intval($_POST['id_archivo']);
$correo_destino = trim($_POST['correo_destino']);

$sql_archivo = "SELECT nombre_archivo FROM archivos WHERE id_archivo = $id_archivo AND id_usuario = $id_usuario_origen LIMIT 1";
$res_archivo = $conn->query($sql_archivo);

if (!$res_archivo || $res_archivo->num_rows === 0) {
    die("❌ No tienes permisos para compartir este archivo.");
}

$archivo = $res_archivo->fetch_assoc();
$nombre_archivo = $archivo['nombre_archivo'];

$sql_usuario = "SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1";
$stmt = $conn->prepare($sql_usuario);
$stmt->bind_param("s", $correo_destino);
$stmt->execute();
$res_usuario = $stmt->get_result();

if ($res_usuario && $res_usuario->num_rows > 0) {
    $usuario_destino = $res_usuario->fetch_assoc();
    $id_usuario_destino = $usuario_destino['id_usuario'];

    $sql_compartir = "
        INSERT INTO archivos_compartidos (id_archivo, id_usuario_origen, id_usuario_destino, fecha_compartido)
        VALUES (?, ?, ?, NOW())
    ";
    $stmt2 = $conn->prepare($sql_compartir);
    $stmt2->bind_param("iii", $id_archivo, $id_usuario_origen, $id_usuario_destino);

    if ($stmt2->execute()) {
        echo "<script>
                alert('✅ Archivo \"$nombre_archivo\" compartido con éxito.');
                window.location.href = 'ver_archivos.php';
              </script>";
    } else {
        die("❌ Error al compartir: " . $conn->error);
    }

} else {
    echo "<script>
            alert('❌ No se encontró un usuario con el correo: $correo_destino');
            window.history.back();
          </script>";
}
?>
