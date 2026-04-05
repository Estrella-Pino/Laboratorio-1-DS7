<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de entrada</title>
    <link rel="stylesheet" href="Problema5.css">
</head>
<body>

<div class="contenedor">
    <form method="post">
        <h3>Formulario entrada de dato</h3>

        <label>Ingrese su nombre:</label>
        <input type="text" name="nombre"
        value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : ''; ?>" required>

        <label>Ingrese su Edad:</label>
        <input type="number" name="edad"
        value="<?php echo isset($_POST['edad']) ? $_POST['edad'] : ''; ?>" required min="0" step="1">

        <input type="submit" value="Confirmar">
    </form>

    <div class="resultado">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $Nombre = trim($_POST['nombre']);
            $Nombre = htmlspecialchars($Nombre, ENT_QUOTES, 'UTF-8');
            $Nombre = ucwords(strtolower($Nombre));

            $Edad = trim($_POST['edad']);
            $Edad = filter_var($Edad, FILTER_SANITIZE_NUMBER_INT);

            if ($Edad === '') {
                echo "Por favor, ingrese su edad.";
            } 
            else if (filter_var($Edad, FILTER_VALIDATE_INT) !== false) {

                $Edad = (int)$Edad;

                echo "<strong>Nombre:</strong> $Nombre <br>";
                echo "<strong>Edad:</strong> $Edad años <br><br>";

                if ($Edad >= 18) {
                    echo "Usted es mayor de edad";
                } else {
                    echo "Usted es menor de edad";
                }

            } else {
                echo "<span class='error'>Error: La edad debe ser un número entero válido.</span>";
            }
        }
        ?>
    </div>
</div>

</body>
</html>