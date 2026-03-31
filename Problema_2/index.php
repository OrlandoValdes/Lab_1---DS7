<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Convertir pulgadas a centímetros</title>
</head>
<body>

<h2>Conversor de pulgadas a centímetros</h2>

<form method="post">
    <label>Introduce las pulgadas:</label>
    <input type="number" step="any" name="pulgadas" required>
    <button type="submit">Convertir</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Leer el valor ingresado
    $pulgadas = floatval($_POST["pulgadas"]);

    // Convertir a centímetros
    $centimetros = $pulgadas * 2.54;

    // Mostrar resultado
    echo "<p>$pulgadas pulgadas equivalen a $centimetros centímetros</p>";
}
?>

</body>
</html>