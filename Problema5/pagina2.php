<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $nombre = $_POST["nombre"];
        $edad = $_POST["edad"];
        if (isset($nombre) && isset ($edad)){
            if (is_string($nombre) && is_numeric($edad)){
                echo "Hola $nombre.";
                if ($edad >= 18){
                    echo " Puedes en las proximas elecciones 2028";
                } else {
                    echo " No puedes votar en las proximas elecciones 2028";
                }
            }
        }
    }
?>