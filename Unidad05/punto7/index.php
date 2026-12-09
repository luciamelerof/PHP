<?php

declare(strict_types=1);

require_once __DIR__ . '/model/Despedible.php';
require_once __DIR__ . '/model/Profesor.php';
require_once __DIR__ . '/model/Alumno.php';
require_once __DIR__ . '/model/Producto.php';
require_once __DIR__ . '/interface/Formateador.php';

$formateador = new class implements Formateador {
    public function formatear(string $texto): string
    {
        return strtolower($texto);
    }
};

$producto = new Producto('Hola', 21.2);
// Imprimo Producto (__toString() lo detecta solo)
echo $producto . '<br>';

// Formateador 
echo $formateador->formatear($producto->nombre) . '<br>';

$alumno = new Alumno();
$profesor = new Profesor();

echo $profesor->despedirse() . '<br>';
echo $alumno->despedirse();