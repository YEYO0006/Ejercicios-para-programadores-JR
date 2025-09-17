<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
$num1=$_POST["numero1"];
$num2=$_POST["numero2"]; 
$operacion=$_POST["operacion"];
$resultado;}
switch ($operacion){
   case "sumar":
  $resultado= $num1+$num2;
   break;
   case "restar":
   $resultado=$num1-$num2;
   break;  
case "multiplicar":
    $resultado=$num1*$num2;
   break;  
case "dividir":
    $resultado=$num1/$num2;  
  break;
  default: 
  print "operacion no vaida";

}

print "El resultado es:".$resultado."<br>";


?>