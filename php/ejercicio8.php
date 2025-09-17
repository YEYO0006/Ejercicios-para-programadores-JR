<?php
class registro{
      public $usuarios = [];
 public function __construct() {
        
        $this->usuarios[] = ['correo' => "ejemplo1@gmail.com"];
        $this->usuarios[] = ['correo' => "ejemplo2@gmail.com"];
      }
public function registrar($correo){

$this->usuarios[] =['correo' => $correo];
}

}

$resultado = new registro();
$resultado->registrar($_POST['correo']);

//$resultado->registrar($correo.$_POST);
print_r($resultado->usuarios);
?>
