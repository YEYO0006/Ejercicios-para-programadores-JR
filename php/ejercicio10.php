<?php
//Dado un array de palabras, devolver todas las que tengan mas de 5 letras
$array =["sandia","manzana","uva"];

for($i=0;$i<count($array);$i++){
$n=mb_strlen($array[$i]);
   if ($n>5){
    var_dump($array[$i]);
 }   

} 
?>