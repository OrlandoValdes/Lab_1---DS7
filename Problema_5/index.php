<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>

    <!-- Estilos CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #43cea2;
            box-shadow: 0 0 5px rgba(67,206,162,0.5);
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: #43cea2;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #2ebf91;
        }

        .resultado {
            margin-top: 15px;
            text-align: left;
            color: #333;
            font-weight: bold;
        }
    </style>
    <!-- Fin de estilos CSS -->
</head>
<body>

<div class="container">
    <h2>Formulario</h2>

    <form method="post" action="">
        <label>Ingrese su nombre:</label>
        <input type="text" name="nombre" required>

        <label>Ingrese su edad:</label>
        <input type="number" name="edad" required>

        <input type="submit" value="Confirmar">
    </form>

    <div class="resultado">
        <!-- Código PHP -->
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
    </div>
</div>

</body>
</html>