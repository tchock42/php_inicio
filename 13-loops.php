<?php include 'includes/header.php';

//while
$i = 0;

while($i < 10){
    echo $i . "<br>";

    $i++;
}

//DOWHILE
$i = 0;

do{
    echo "$i <br>";
    $i++;
}while($i <10);

//for loop

for($i =0; $i<10; $i++){
    echo $i . "<br>";
}

//3 imprimir fizz
//5 imprimir buzz
//3 y 5 imprimir fizz buzz
echo "<br> Ejercicio de fizz buzz";
for ($i = 0; $i<100; $i++){
    if($i%3 === 0 && $i%5 === 0){
        echo "<br> $i entonces es fizz buzz";
    }else if($i%5 === 0){
        echo "<br> $i entonces es buzz";
    }else if($i%3 === 0){
        echo "<br> $i entonces es fizz ";
    }else{
        echo "<br> solo $i";
    }
}

$clientes = array('Pedro', 'Juan', 'Karen');
//foreach para recorrer un arreglo
foreach($clientes as $cliente ){
    echo $cliente . '<br/>';
}

//for para recorrer un arreglo usando count para conocer su longitud
for($i = 0; $i < count($clientes); $i++){
    echo $clientes[$i] . '<br/>';
}

//foreach para recorrer los elementos de un arreglo asociativo
$cliente = [
    'nombre' => 'Jacob',
    'saldo' => 200,
    'tipo' => 'Premium'
];
foreach( $cliente as $key => $valor):
    echo $key . " - " . $valor . '<br/>';
endforeach; //la iteracion es sobre los valores, no los keys

include 'includes/footer.php';