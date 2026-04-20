<?php include 'includes/header.php';

$carrito =  ['Tablet', 'Computadora', 'Televisión'];

//in_array - buscar elementos de un arreglo
var_dump(in_array('Tablet', $carrito)); //true
var_dump(in_array('Audifonos', $carrito)); //false

//ordenar los elementos de un arreglo
$numeros = array(1,3,4,5,1,2); 
sort($numeros); //de menor a mayor
echo "<br>sort ordena de forma ascendente";
echo "<pre>";
var_dump($numeros);
echo "</pre>";

rsort($numeros);
echo "<br>rsort ordena de forma inversa";
echo "<pre>";
var_dump($numeros);
echo "</pre>";

//ordenar areglo asociativo
$cliente = array(
    'saldo' => 200,
    'tipo' => 'Premium',
    'nombre' => 'Jacob'
);
echo "<br>arreglos asociativos - arreglo original";
echo "<pre>";
var_dump($cliente); //se imprime el arreglo asociativo original
echo "</pre>";

asort($cliente); //ordena de forma ascendente arreglo asociativo por valores, no por llaves
echo "<br>asort ordena de forma ascendente, primero numeros y luego letras";
echo "<pre>";
var_dump($cliente); 
echo "</pre>";

arsort($cliente); //ordena de forma inversa los valores de un arreglo asociativo
echo "<br> arsort ordena de forma inversa los valores de un arreglo asociativo";
echo "<pre>";
var_dump($cliente); 
echo "</pre>";

ksort($cliente); //ordena de forma ascendente las keys del arreglo
echo "<br>ksort ordena de forma ascendente los keys del arreglo asociativo";
echo "<pre>";
var_dump($cliente); //
echo "</pre>";
krsort($cliente); //ordena de forma descendente las keys del arreglo
echo "<br>krsort ordena de forma inversa las keys del arreglo asociativo";
echo "<pre>ksort";
var_dump($cliente); //
echo "</pre>";
include 'includes/footer.php';