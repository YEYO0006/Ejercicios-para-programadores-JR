<?php 
//escribir una funcion que reciba un numero y devuelva si es capicua o no

$cadena =  5005;

function capicua($numero){
strval($numero);
strrev(strval($numero));

if(strval($numero) == strrev(strval($numero)) ){
echo "es capicua";
} else {
    echo "no es capicua";
}
}
capicua($cadena);
?>