<?php
$expresion = "";
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mantener la expresión anterior
    if (isset($_POST["operacion"])) {
        $expresion = $_POST["operacion"];
    }

    // Detectar botón presionado
    if (isset($_POST["btn"])) {
        $btn = $_POST["btn"];

        if ($btn == "AC") {
            $expresion = "";
            $resultado = "";
        } elseif ($btn == "DEL") {
            $expresion = substr($expresion, 0, -1);
        } elseif ($btn == "=") {
            if (!empty($expresion)) {
                $expresion = str_replace("%", "/100", $expresion);
                try {
                    eval("\$resultado = $expresion;");
                } catch (Throwable $e) {
                    $resultado = "Error";
                }
            }
        } else {
            $expresion .= $btn;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Calculator</title>
</head>
<body>
    <div class="container">
        <form method="POST">
            <input type="text" name="operacion" class="display"
                value="<?php echo $expresion; ?>" readonly />

            <input type="text" class="display"
    value="<?php echo $resultado; ?>" readonly />
            
            <div class="buttons">
                <button class="operator" type="submit" name="btn" value="AC">AC</button>
                <button class="operator" type="submit" name="btn" value="DEL">DEL</button>
                <button class="operator" type="submit" name="btn" value="%">%</button>
                <button class="operator" type="submit" name="btn" value="/">/</button>

                <button type="submit" name="btn" value="7">7</button>
                <button type="submit" name="btn" value="8">8</button>
                <button type="submit" name="btn" value="9">9</button>
                <button class="operator" type="submit" name="btn" value="*">*</button>

                <button type="submit" name="btn" value="4">4</button>
                <button type="submit" name="btn" value="5">5</button>
                <button type="submit" name="btn" value="6">6</button>
                <button class="operator" type="submit" name="btn" value="-">-</button>

                <button type="submit" name="btn" value="1">1</button>
                <button type="submit" name="btn" value="2">2</button>
                <button type="submit" name="btn" value="3">3</button>
                <button class="operator" type="submit" name="btn" value="+">+</button>

                <button type="submit" name="btn" value="0">0</button>
                <button type="submit" name="btn" value="00">00</button>
                <button type="submit" name="btn" value=".">.</button>
                <button class="operator" type="submit" name="btn" value="=">=</button>
            </div>
        </form>
    </div>
</body>
</html>