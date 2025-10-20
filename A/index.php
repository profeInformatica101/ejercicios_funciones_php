<?php
require_once "funciones.php";
$x = 3;
$y = 2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
    h2 { color: red;}
    h3 { color: green;}
    h4 { color: yellow;}
    </style>
    <h1><?= sumar(5,1)?></h1>
 <h2><?= saludar("Juan")?></h2>
 <h2><?= saludar("Juan", "Adios")?></h2>
 <h3><?= sumaTotal(5) ?></h3>
 <h3><?= sumaTotal(5,3) ?></h3>
 <h3><?= sumaTotal(5,3,4) ?></h3>
 <h4>x: <?= $x ?></h4>
 <h4>y: <?= $y ?></h4>
<?php swap($x, $y); ?>
 <h4>x: <?= $x ?></h4>
 <h4>y: <?= $y ?></h4>


<?php
    $doble = crearMultiplicador(2);
    echo "doble de 3 " . $doble(3) . "<br>";

    $triple = crearMultiplicador(3);
    echo "triple de 3 ". $triple(3);


echo "<br";
print_r(stats([3,4,5,2,1])) ;
?>



</body>
</html>

