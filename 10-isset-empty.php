<?php include 'includes/header.php';

$clientes = [];
$clientes2 = array();
$clientes3 = array('Pedro', 'Juan', 'Karen');
$cliente = [
    'nombre' => 'Juan',
    'saldo' => 200
];

//Revisar sin un array está vacío. Si el argumento es un arreglo vacio, imprime true
var_dump( empty($clientes)); //imprime true
var_dump( empty($clientes3)); //imprime false

//Isset - revisa si un arreglo está creado o una propiedad está definida
echo "<br>";
var_dump( isset($clientes4)); //imprime false

//Revisa si existe una propiedad en un arreglo
echo "<br>";
var_dump(isset($cliente['nombre'])); //imprime true

include 'includes/footer.php'; //