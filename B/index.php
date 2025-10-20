<?php 
include_once __DIR__ . "/" . "funciones.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B</title>
</head>
<body>
    <h1><?php
        if( esPar(4)) {
            echo "es par";
        }else{
            echo "no es Par";
        }
    ?>
    </h1>

    <h2>Factorial de <mark>5</mark> = <?= factorial(5) ?></h2>
    <br>

    <h3>Potencia</h3>
    <p> <?=potencia(2,3) ?> 
</body>
</html>
