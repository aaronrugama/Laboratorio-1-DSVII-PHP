<?php
    function convertiCmPulg($cm){
        $pulg = 2.54;
         return $cm / $pulg;
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $cm = $_POST["centimetros"];
        if (is_numeric($cm)){
            $resultado = convertiCmPulg($cm);
        } else {
            $resultado = "Ingrese un valor valido";
        }
    }
        
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Centimetros a Pulgadas</title>
</head>
<body>
    <form class=form-register method="POST">
        <h4>Converidor centímetros a pulgadas</h4>
        <input class="controls" type="text" name="centimetros" id="centimetros" placeholder="Ingrese los centímetros">
        <button class="buttons">Calcular Pulgadas</button>
    </form>

    <section class=form-result>
        <h4>Pulgadas:</h4>
        <p>
            <?php
                if (isset($resultado)) {
                    echo $resultado;
                }
            ?>
        </p>
    </section>
</body>
</html>