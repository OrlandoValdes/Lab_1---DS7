<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Área de una circunferencia</title>
</head>
<body>

<h2>Calcular el área de una circunferencia</h2>

<form method="post">
    <label>Introduce el radio:</label>
    <input type="number" step="any" name="radio" required>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Obtener el radio
    $radio = floatval($_POST["radio"]);

    // 2. Calcular el área
    $area = pi() * pow($radio, 2);

    // 3. Mostrar el resultado
    echo "<p>El área de la circunferencia es: $area</p>";
}
?>

</body>
</html>