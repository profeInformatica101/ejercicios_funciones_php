<?php
/**
Funciones matemáticas: 
- media($numeros)
- potencia($base, $exp)
- esPar($n)
- factorial($n).
*/

function esPar(int $n) : bool {
    return $n % 2 == 0;

}


function factorial(int $numero) : int {
    $resultado = 1;
    for($i=1; $i <= $numero; $i++){
        $resultado *= $i;
    }
    return $resultado;
}

function potencia($base, $exp){
    $resultado = 1;
    $contador = 0;
    while( $contador < $exp ){
      $resultado = $base * $resultado;
      $contador++;
    }

    return $resultado;
}

?>