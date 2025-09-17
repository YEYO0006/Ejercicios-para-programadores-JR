<?php
//simular una calculadora con funciones, sumar, restar, multiplicar y dividir

class calculadora{
 public $numero1=10.30;
 public $numero2=2;

 public function sumar(){
if ($this->numero1>0){


    $suma=$this->numero1+$this->numero2;
    echo "La suma de:".$this->numero1."+".$this->numero2."=".$suma;
}

 }
 public function restar(){
if ($this->numero1>0){
    $resta=$this->numero1-$this->numero2;
    echo "La resta de:".$this->numero1."-".$this->numero2."=".$resta;
}

 }
 public function multiplicar(){
if ($this->numero1>0){
    $multiplicacion=$this->numero1*$this->numero2;
    echo "La multiplicacion:".$this->numero1."x".$this->numero2."=".$multiplicacion;
}

 }
  public function dividir(){
if ($this->numero1>0){
    $division=$this->numero1/$this->numero2;
    echo "La division:".$this->numero1."/".$this->numero2."=".$division;
}

 }
}

echo "<h3><I>Mi primera calculadora<I><h3\><br>";
$resultado = new calculadora();
$resultado->dividir();
//echo '<div class="' . $this->numero1 . '">Este es un div con clase dinámica</div>';
//echo '<div class="' . $this->numero2 . '">Este es un div con clase dinámica</div>';


?>