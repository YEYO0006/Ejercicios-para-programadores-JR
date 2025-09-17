<?php
//contar cuentas veces aparece una letra en una cadena

$cadena = "holaaas";
$contador = 0; 
$letra = "s";

    for ($contador; $i < mb_strlen($cadena); $i++) {
        if ($cadena[$i] == $letra) {
            $contador++;
        }
    }
    echo "El caracter $letra aparece $contador veces en la cadena '$cadena'.";

?>

