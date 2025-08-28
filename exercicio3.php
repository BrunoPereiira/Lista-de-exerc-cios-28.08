<?php

$valor = 150;

if ($valor >500) {
    $valordesconto = $valor *20/100;
    $valorfinal = $valor - $valordesconto;
    echo ($valorfinal);
} elseif ($valor >=200 && $valor <=500) {
    $valordesconto = $valor *10/100;
    $valorfinal = $valor - $valordesconto;
    echo ($valorfinal);
} elseif ($valor <200) {
    echo ($valor);
}
?>