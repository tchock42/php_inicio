<?php include 'includes/header.php';

//variables
$nombre = "Juan";
echo $nombre;
var_dump($nombre);

//crear variables con mas comportamiento de constante
define('constante', "Este es el valor de la constante");
echo constante; //se imprimen diferente las constantes, sin el $

const constante2 = "Hola 2";
echo constante2;

include 'includes/footer.php';