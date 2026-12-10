<?php
    require_once __DIR__ . '/model/Producto.php';

    $producto1 = new Producto('hola', 8.2);
    
    echo 'Creados: ' . Producto::getProductosCreados() . '<br>';

    echo $producto1;
?>