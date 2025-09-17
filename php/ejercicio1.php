<?php
//calcular un numero factorial
$num=6;
$acumulator=1;

for ($i = 1; $i <= $num; $i++) {
    $acumulator = $acumulator * $i;
    echo "$i: $acumulator <br>";
}
echo "El factorial de $num es: $acumulator <br>";
?>