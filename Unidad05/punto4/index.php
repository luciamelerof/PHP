<?php
require_once __DIR__ . '/model/Empleado.php';
require_once __DIR__ . '/model/Comercial.php';

// Crea un empleado de prueba
$empleado = new Comercial('hola', 12.2, 125);
echo $empleado->descripcion();
