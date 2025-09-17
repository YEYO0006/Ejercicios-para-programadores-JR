<?php
//crear un programa que inverta una cadena sin usar funciones predeterinadas 
/*
->hola
->aloh
*/
//variable que almacena la cadena
//ciclo for

$str = 'hola';

// Output: 17
for($i=mb_strlen($str)-1;$i>=0;$i--)
   print($str[$i]);
?>

