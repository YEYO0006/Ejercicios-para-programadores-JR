<?php

$usuarios = [
    ['correo' => "ejemplo1@gmail.com"],
    ['correo' => "ejemplo2@gmail.com"]
];

function registrar($correo) {
    global $usuarios;
    $usuarios[] = ['correo' => $correo];
}

registrar($_POST['correo']);
print_r($usuarios);
?>
