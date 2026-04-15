<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Área de una circunferencia</title>
     
    <!-- Estilos CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            width: 320px;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            outline: none;
            transition: border 0.3s;
        }

        input:focus {
            border-color: #4facfe;
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: #4facfe;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #00c6ff;
        }

        p {
            margin-top: 10px;
            font-weight: bold;
            color: #333;
        }
    </style>
    <!-- Fin de estilos CSS -->
</head>
<body>

<div class="container">
    <h2>Calcular área y perímetro</h2>

    <form method="post">
        <label>Introduce el radio:</label>
        <input type="number" step="any" name="radio" required>
        <button type="submit">Calcular</button>
    </form>

    <!-- Código PHP -->
    <?php
    //Recibe datos y hace los cálculos de área y perímetro
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $radio = floatval($_POST["radio"]);

        // Área
        $area = pi() * pow($radio, 2);

        // Perímetro (circunferencia)
        $perimetro = 2 * pi() * $radio;

        echo "<p>Área: $area</p>";
        echo "<p>Perímetro: $perimetro</p>";
    }
    ?>
</div>

</body>
</html>