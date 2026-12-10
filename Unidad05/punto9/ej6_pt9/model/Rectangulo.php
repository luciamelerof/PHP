<?php

require_once __DIR__ . '/Figura.php';

class Rectangulo extends Figura
{
    public function __construct(private float $ancho, private float $alto) {}

    public function getAlto() : float{
        return $this->alto;
    }

    public function getAncho() : float {
        return $this->ancho;
    }
    #[Override]
    public function calcularArea(): float
    {
        return $this->ancho * $this->alto;
    }
}
