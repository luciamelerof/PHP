<?php
require_once __DIR__ . '/Empleado.php';
require_once __DIR__ . '/Comercial.php';

// Crea un empleado de prueba
$empleado = new Comercial('hola', 12.2, 125);
echo $empleado->descripcion();
