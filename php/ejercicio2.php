<?php
//Serie Fibonacci
$num=5; //cuantas iteraciones, ciclos o vueltas tendra el bucle o el for

$base1= 0; //representa el valor de f0
$base2= 1; //representa el valor de f1

echo "Serie Fibonacci: <br>";


for ($base1; $i < $num; $i++) {
    
    $suma = $base1 + $base2;
    $base1 = $base2;
    $base2 = $suma;
    echo "El termino" .$i+1 ." es " .$base1."<br>";
}

echo "El termino $num de la serie fibonacci es: $base1 <br>";

?>