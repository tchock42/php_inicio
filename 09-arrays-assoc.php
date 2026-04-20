<?php include 'includes/header.php';

$cliente = [
    'nombre' => 'Juan',
    'saldo' => 200,
    'informacion' => [
        'tipo' => 'premium',
        'disponible' => 100
    ]
];
echo "<pre>"; 
var_dump($cliente);
echo "</pre>";

//acceder a los elementos del arreglo asociativo

var_dump($cliente['nombre']); //imprime string(4) "Juan"
var_dump($cliente['saldo']); //imprime int(200)
var_dump($cliente['informacion']['disponible']); //si se deja hasta 'informacion' eso imprime el arreglo informacion //imprime 100

//agregar una nueva propiedad al arreglo asociativo
$cliente['codigo'] = 1209192012; //si no existe, agrega la propiedad al final
echo "<pre>"; 
var_dump($cliente);
echo "</pre>";


include 'includes/footer.php';