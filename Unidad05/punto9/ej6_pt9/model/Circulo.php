<?php

require_once __DIR__ . '/Figura.php';

/*Problema 6. Figuras geométricas
Define una clase abstracta Figura con un método abstracto calcularArea(). Implementa las clases Rectangulo y Circulo.

Haz que cada clase calcule el área correspondiente.
Escribe una función que reciba un objeto de tipo Figura y muestre su área.
Marca una de las clases hijas como final.
Explica qué ocurriría si intentaras crear una clase hija de esa clase final.
Conceptos: clases abstractas, redefinición, polimorfismo y final.*/

final class Circulo extends Figura
{
    public function __construct(private float $radio) {}

    public function getRadio()
    {
        return $this->radio;
    }

    #[Override]
    public function calcularArea(): float
    {
        return pi() * ($this->radio * $this->radio);
    }
}


