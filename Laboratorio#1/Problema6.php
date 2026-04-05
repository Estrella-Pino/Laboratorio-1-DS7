<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora </title>
    <link rel="stylesheet" href="Problema6.css">
    
</head>
<body>

<div class="Calculadora">
    <h2>Calculadora </h2>

    <form method="post">
        <input type="number" name="num1" placeholder="Número 1" step="any" required>
        <input type="number" name="num2" placeholder="Número 2" step="any" required>

        <div class="buttons">
            <button type="submit" name="operacion" value="suma" class="sum">+</button>
            <button type="submit" name="operacion" value="resta" class="rest">-</button>
            <button type="submit" name="operacion" value="multiplicacion" class="mult">×</button>
        </div>
    </form>

    <div class="result" id="resultado">
        <?php
            $resultadoTexto = "Resultado: --";

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $num1 = trim($_POST['num1']);
                $num2 = trim($_POST['num2']);
                $operacion = $_POST['operacion'];

            if (is_numeric($num1) && is_numeric($num2)) {
                $num1 = (float)$num1;
                $num2 = (float)$num2;

                    switch ($operacion) {
                        case 'suma':
                            $resultado = $num1 + $num2;
                            $simbolo = "+";
                        break;
                        case 'resta':
                            $resultado = $num1 - $num2;
                            $simbolo = "-";
                        break;
                        case 'multiplicacion':
                            $resultado = $num1 * $num2;
                            $simbolo = "×";
                        break;
                    default:
                            $resultadoTexto = "Operación no válida";
                    }

                    if (isset($resultado)) {
                        $resultadoTexto = "$num1 $simbolo $num2 = " . number_format($resultado, 2);
                    }
                        } else {
                            $resultadoTexto = "Ingrese números válidos";
                        }
                        echo $resultadoTexto;
            }            
        ?>
        </div>
    </div>
</body>
</html>