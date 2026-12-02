<?php
class Comercial extends Empleado
{
    public function __construct(
        private string $nombre,
        private float $salario,
        private float $comision
    ) {
        parent::__construct($nombre, $salario);
    }

    public function getComision()
    {
        return $this->comision;
    }

    public function descripcion()
    {
        return parent::descripcion() . ' - ' . $this->getComision();
    }

    #[Override]
    public function ingresosMensuales()
    {
        return parent::ingresosMensuales() + $this->getComision();
    }
}

// Crea un empleado 
$empleado = new Comercial('hola', 12.2, 125);
echo $empleado->descripcion();
