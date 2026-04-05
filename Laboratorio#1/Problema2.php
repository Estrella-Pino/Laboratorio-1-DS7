<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor de pulgadas a centímetros</title>
    <link rel="stylesheet" href="Problema2.css">
</head>
<body>
    <div class="contenedor">
        <h1>Conversor de pulgadas a centímetros</h1>

        <form action="" method="post">
            <label for="pulgadas">Ingrese la medida en pulgadas</label>
            <input type="number" step="any" id="pulgadas" name="Pulgadas" required>
            <input type="submit" value="Calcular">
        </form>

    <div class="resultado">
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $pulgadas = $_POST["Pulgadas"];

            $centimetros = $pulgadas * 2.54;

            echo "<p>$pulgadas pulgadas son equivalentes a " . round($centimetros, 2) . " centímetros.</p>";
            }
        ?>
    </div>

</body>
</html>
