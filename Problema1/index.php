<?php
    function calcularArea($radio){
        $pi = 3.1416;
        return $pi * ($radio ** 2);
    }

    $resultado = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $radio = $_POST["radio"];

        if (is_numeric($radio) && $radio > 0) {
            $resultado = calcularArea($radio);
        } else {
            $resultado = "Ingrese un valor valido";
        }
    }
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Área de un círculo</title>
</head>
<body>
    <form class=form-register method="POST">
        <h4>Área de un circulo</h4>
        <input class="controls" type="text" name="radio" id="radio" placeholder="Ingrese el radio del círculo">
        <button class="buttons">Calcular Área</button>
    </form>

    <section class=form-result>
        <h4>Área del círculo:</h4>
        <p>
            <?php
                if ($resultado !== "") {
                    echo $resultado;
                }
            ?>
        </p>
    </section>
</body>
</html>