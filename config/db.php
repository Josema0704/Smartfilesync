<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "smartfilesync";

$conn = new mysqli($host, $user, $password, $dbname);

// Forzar codificación UTF-8
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
