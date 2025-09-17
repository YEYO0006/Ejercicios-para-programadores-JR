<?php
//crear una funcion que ordene un array de numeros usando el metodo burbuja
//Una matriz con valores para ordenar
//Un bucle interno que recorre la matriz e intercambia valores si el primer valor es mayor que el siguiente. 
//Un bucle externo que controla cuántas veces debe ejecutarse el bucle interno

$matriz = array(64, 34, 25, 12, 22, 11, 90);
function burbuja($array){
    $n = count($array);
    for($i=0; $i<$n-1; $i++){
        for($j=0; $j<$n-$i-1; $j++){
            if($array[$j] > $array[$j+1]){
                //intercambiar
                $temp = $array[$j];
                $array[$j] = $array[$j+1];
                $array[$j+1] = $temp;
            }
        }
    }
    return $array;
}

echo "Array original: ";
print_r($matriz);
$ordenado = burbuja($matriz);
echo "<br>Array ordenado: ";
print_r($ordenado); 



?>