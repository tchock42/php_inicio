<?php 
declare(strict_types = 1);
include 'includes/header.php';

function usuarioAutenticado(bool $autenticado): string|int{ //string es el tipo de dato que retorna la funcion
    if ($autenticado){
        return "El usuario está autenticado";
    }else{
        return 20;
    }
}

$usuario = usuarioAutenticado(false);

echo $usuario;

include 'includes/footer.php';