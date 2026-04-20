<?php include 'includes/header.php';
$autenticado = true;
$admin = true;
if($autenticado || $admin){
    echo "usuario autenticado correctamente";
}else{
    echo "usuario no autenticado, debe ser administrador";
}
echo "<br>";
//if anidados
$cliente = [
    'nombre' => 'Jacob',
    'saldo' => 200,
    'informacion' => [
        'tipo' => 'Regular'
    ]
    ];
if( !empty($cliente) ){
    echo "El arreglo de cliente no está vacío";
    if ($cliente['saldo'] > 0 ){
        
        echo "<br>El saldo del cliente está disponible";
    }else{
        echo "<br>No hay saldo";
    }
}

//else if
if( $cliente['saldo'] > 0){
    echo "<br>El cliente tiene saldo";
}else if( $cliente['informacion']['tipo'] === 'Premium'){
    echo "<br> El cliente es Premium";
}else{
    echo "<br> No hay cliente definido o no tiene saldo o no es premium";
}

echo "<br>";
//switch
$tecnologia = 'PHP';
switch($tecnologia){
    case 'PHP':
        echo "PHP, un excelente lenguaje";
        break;
    case 'Javascript':
        echo "Genial, el lenguaje de la web";
        break;
    case 'HTML':
        echo 'Emmm....';
        break;
    default:
        echo "Algun lenguaje que no se cual es";
}
include 'includes/footer.php';