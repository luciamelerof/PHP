<?php
require_once __DIR__ . '/model/Figura.php'; 
require_once __DIR__ . '/model/Circulo.php';
require_once __DIR__ . '/model/Rectangulo.php';

function saltoLinea() : void {
    echo '<br>';
}

function mostrarArea(Figura $figura): void
{
    echo 'Área de ' . strtolower(get_class($figura)) . ': ' . number_format($figura->calcularArea());
}

$circulo = new Circulo(1.2);
$rectangulo = new Rectangulo(1, 12);

mostrarArea($circulo);
saltoLinea();
mostrarArea($rectangulo);
