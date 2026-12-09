<?php
class Producto
{
    public function __construct(public string $nombre, public float $precio) {}

    public function __toString()
    {
        return $this->nombre . ' - ' . $this->precio;
    }
}
