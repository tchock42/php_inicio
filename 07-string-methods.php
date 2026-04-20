<?php include 'includes/header.php';
$nombreCliente = "         Jacob Gomez";
echo strlen($nombreCliente); //imprime la longitud de nombreCliente
var_dump($nombreCliente); //imprime el tipo de variable y longitud

//Eliminar espacios en blanco
$texto = trim($nombreCliente); //corta el texto en blanco
echo strlen($texto); //imprime la longitud  de texto cortado

//convertirlo a mayusculas
echo strtoupper($nombreCliente);

//convertirlo en monisculas
echo strtolower($nombreCliente);

$email1 = "correo@correo.com";
$email2 = "Correo@correo.com";

var_dump(strtolower($email1) === strtolower($email2)); //imprime true

//reemplazar elemento de un string
echo str_replace('Jacob', 'J', $nombreCliente); //(elemento a reemplazar, reemplazo, variable)

//revisa si un string exsite o no
echo strpos($nombreCliente, 'Jacob'); //imprime la posicion 9, si no estuviera el string, no imprime nada

//concatenar strings
$tipoCliente = "Premium";
echo "<br>";
echo "El cliente" . $nombreCliente . " es " . $tipoCliente;
//otra forma de concatenar
echo "<br>";
echo "El cliente {$nombreCliente} es ${tipoCliente} "; //con llaves simples no funciona

include 'includes/footer.php';