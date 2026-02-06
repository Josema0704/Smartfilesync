<?php
// eliminar_bd.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirm1 = $_POST['confirm1'] ?? '';
    $confirm2 = $_POST['confirm2'] ?? '';
    $confirm3 = $_POST['confirm3'] ?? '';

    if ($confirm1 === 'SI' && $confirm2 === 'SI' && $confirm3 === 'SI') {
        // Aquí iría la lógica para eliminar la base de datos
        // Ejemplo:
        try {
            $pdo = new PDO("mysql:host=localhost", "root", "");
            $pdo->exec("DROP DATABASE smartfilesync");
            echo "<h2 style='color:red;'>⚠ Base de datos eliminada con éxito</h2>";
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "<h3 style='color:orange;'>❌ No confirmaste todas las advertencias. La base de datos NO se eliminó.</h3>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Base de Datos</title>
</head>
<body style="font-family: Arial; text-align:center; padding:30px;">
    <h1 style="color:red;">⚠ Eliminar Base de Datos</h1>
    <p>Esta acción es <b>irreversible</b>. Debes confirmar varias veces que realmente deseas eliminar la base de datos <b>SmartFileSync</b>.</p>

    <form method="post" onsubmit="return confirm('¿Seguro que deseas continuar? Esto borrará todo.')">
        <p>Escribe <b>SI</b> para confirmar:</p>
        <input type="text" name="confirm1" required><br><br>

        <p>Vuelve a escribir <b>SI</b> para estar completamente seguro:</p>
        <input type="text" name="confirm2" required><br><br>

        <p>Última confirmación, escribe <b>SI</b> nuevamente:</p>
        <input type="text" name="confirm3" required><br><br>

        <button type="submit" style="background:red; color:white; padding:10px 20px; border:none; border-radius:5px;">Eliminar Base de Datos</button>
    </form>
</body>
</html>
