<?php include 'includes/header.php';

$productos = [
    [                                   //este es un arreglo asociativo
        'nombre' => 'Tablet',
        'precio' => 200,
        'disponible' => true
    ],
    [                                   //este es otro arreglo asociativo
        'nombre' => 'Television 24"',
        'precio' => 300,
        'disponible' => true
    ],
    [
        'nombre' => 'Monitor Curvo',
        'precio' => 400,
        'disponible' => false
    ]
];

//forma 1, usando operadores ternarios:
foreach( $productos  as $producto){ ?> <!--cierra el servidor de php -->
    <li>                                <!--codigo html-->
        <p>Producto: <?php echo $producto['nombre']; ?> </p> <!--abre php para imprimir los atributos-->
        <p>Precio: <?php echo "$ " . $producto['precio']; ?> </p>
        <p><?php echo ($producto['disponible']) ? 'Disponible' : 'No disponible' ?> </p>
    </li>
    <?php                               //abre servidor de php
}
//forma 2, usando condicionales:
foreach( $productos  as $producto){ ?> <!--cierra el servidor de php -->
    <li>                                <!--codigo html-->
        <p>Producto: <?php echo $producto['nombre']; ?> </p> <!--abre php para imprimir los atributos-->
        <p>Precio: <?php echo "$ " . $producto['precio']; ?> </p>
        <?php                                   //abre otra vez php
            if($producto['disponible']):        //evalua si producto está disponible
                echo "<p>Disponible</p>";       //genera codigo html con php
            else:
                echo "<p>No disponible</p>";
            endif;
        ?>
    </li>
    <?php                               //abre servidor de php
}


include 'includes/footer.php';