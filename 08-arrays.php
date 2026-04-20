<?php include 'includes/header.php';

$carrito = ['Tablet', 'Television', 'Computadora'];

//util para ver los contenidos de un array
echo "<pre>"; //agrega preformateado al codigo siguiente
var_dump($carrito);
echo "</pre>"; //cierra etiiqueta

//acceder a un elemento del array
echo $carrito[1]; //imprime televisión

//agregar un nuevo elemento
$carrito[3] = 'Nuevo Producto';

//añadir un elemento nuevo al final
array_push($carrito, 'Audifonos'); //

//añadir al inicio recorriendo todos los elementos
array_unshift($carrito, 'Smartwatch'); //

echo "<pre>"; 
var_dump($carrito);
echo "</pre>"; 

$cliente = array('Cliente1', 'Cliente2', 'Cliente3');

echo "<pre>"; 
var_dump($cliente);
echo "</pre>";
include 'includes/footer.php';