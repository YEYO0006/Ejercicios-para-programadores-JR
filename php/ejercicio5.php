<?php
//objetivo: crear una clase circulo con radio y dos metodos/funciones para calcular: area y perimetro
/*
$pi=3.1416;
$radio=4.5;  

if($radio>0){
    $area=$pi*($radio*$radio);
    $perimetro=2*$pi*$radio;
    echo "El area del circulo es: $area <br>";
    echo "El perimetro del circulo es: $perimetro";
}
 */

class circulo {
  
  public $radio= 6;
  public $pi= 3.1416;
  
    public function area(){
        if($this->radio>0){
            $area= $this->pi*$this->radio*$this->radio;
            echo "El area del circulo es: $area <br>";
        }
    }
    public function perimetro(){
        if($this->radio>0){
            $perimetro=2*$this->pi*$this->radio;
            echo "El perimetro del circulo es: $perimetro";
        }
    }

}

echo "<h1>Calculo del area y perimetro de un circulo</h1>";
$resultado= new circulo();
$resultado->area();
$resultado->perimetro();
?>