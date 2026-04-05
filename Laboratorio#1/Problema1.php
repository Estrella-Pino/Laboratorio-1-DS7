<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Área y Perímetro del Círculo</title>
    <link rel="stylesheet" href="Problema1.css">
</head>

<body>

<div class="contenedor">
    <h1>Área y Perímetro del Círculo</h1>

    <form method="post">
        <label for="radio">Ingrese el radio:</label><br>
        <input type="number" step="any" id="radio" name="radio"><br>

        <input type="submit" name="calcular" value="Calcular">
        <button type="submit" name="limpiar">Limpiar</button>
    </form>

    <div class="resultado">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            if (isset($_POST["limpiar"])) {
                echo "";
            } 
            else if (isset($_POST["calcular"])) {

                $radio = trim($_POST["radio"]);

                if (is_numeric($radio)) {
                    $radio = (float)$radio;

                    $area = pi() * pow($radio, 2);
                    $perimetro = 2 * pi() * $radio;

                    echo "Área: " . number_format($area, 2) . "<br>";
                    echo "Perímetro: " . number_format($perimetro, 2);
                } else {
                    echo "Ingrese un valor válido";
                }
            }
        }
        ?>
    </div>
</div>
</body>
</html>
