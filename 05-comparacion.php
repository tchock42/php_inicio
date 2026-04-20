<?php include 'includes/header.php';

$numero1 = 20;
$numero2 = 30;
$numero3 = 30;
$numero4 = "30";

var_dump($numero1 > $numero2);
echo "<br/>";

var_dump($numero1 < $numero2);
echo "<br/>";

var_dump($numero1 >= $numero2);
echo "<br/>";

var_dump($numero1 <= $numero2);
echo "<br/>";

var_dump($numero1 == $numero3);
echo "<br/>";

var_dump($numero1 == $numero4);
echo "<br/>";

var_dump($numero1 === $numero4);
echo "<br/>";

var_dump($numero1 <=> $numero2); //si el numero de la derecha es mayor que el de la derecha, despliega -1                            
echo "<br/>";

var_dump($numero2 <=> $numero3); //si los numeros son iguales, despliega 0
echo "<br/>";

var_dump($numero2 <=> $numero1); //si el numero de la izquierda es mayor, despliega 1
echo "<br/>";
include 'includes/footer.php';