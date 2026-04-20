<?php 
declare(strict_types = 1);
include 'includes/header.php';

function sumar(int $numero1=0, int $numero2=0){ //se inicializa en 0 para que no aparezca error
    echo $numero1;
    echo "<br>" . $numero1 - $numero2;
}

sumar(numero2: 50, numero1: 5);

include 'includes/footer.php';