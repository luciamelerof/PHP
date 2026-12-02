<?php
class Empleado
{
    public function __construct(
        private string $nombre,
        private float $salario
    ) {}

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getSalario()
    {
        return $this->salario;
    }

    public function descripcion()
    {
        return $this->getNombre() . ' - ' . $this->getSalario();
    }

    public function ingresosMensuales()
    {
        return $this->getSalario();
    }
}

