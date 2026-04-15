<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Convertir pulgadas a centímetros</title>

     <!-- Estilos CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 340px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            text-align: left;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102,126,234,0.5);
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: #667eea;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5a67d8;
        }

        p {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
    </style>
    <!-- Fin de estilos CSS -->
</head>
<body>

<div class="container">
    <h2>Conversor de pulgadas a centímetros</h2>

    <form method="post">
        <label>Introduce las pulgadas:</label>
        <input type="number" step="any" name="pulgadas" required>
        <button type="submit">Convertir</button>
    </form>

    <!-- Código PHP -->
    <?php
    //Recibe datos y hace calculo de pulgadas a centímetros
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pulgadas = floatval($_POST["pulgadas"]);
        $centimetros = $pulgadas * 2.54;
        echo "<p>$pulgadas pulgadas equivalen a $centimetros centímetros</p>";
    }
    ?>
</div>

</body>
</html>