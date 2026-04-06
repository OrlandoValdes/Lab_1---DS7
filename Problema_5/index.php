<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>

<form method="post" action="">
    Ingrese su nombre:
    <input type="text" name="nombre">
    <br><br>

    Ingrese su edad:
    <input type="number" name="edad">
    <br><br>

    <input type="submit" value="Confirmar">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //Obtener datos (evita errores si no existen)
    $nombre = $_POST["nombre"] ?? "";
    $edad = $_POST["edad"] ?? "";

    //TRIMMING (eliminar espacios)
    $nombre = trim($nombre);
    $edad = trim($edad);

    //NORMALIZACIÓN (minúsculas)
    $nombre = strtolower($nombre);

    //SANITIZACIÓN (evitar HTML o código malicioso)
    $nombre = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
    $edad = htmlspecialchars($edad, ENT_QUOTES, 'UTF-8');

    //Mostrar datos
    echo "El nombre es: " . stripslashes($nombre) . "<br>";

    // Validación básica
    if (is_numeric($edad)) {
        if ($edad > 18) {
            echo "Usted puede votar en las próximas elecciones 2028";
        } else {
            echo "Usted no es mayor de edad";
        }
    } else {
        echo "Edad no válida";
    }
}
?>

</body>
</html>