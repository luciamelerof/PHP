<?php
/*Problema 5. Productos de una tienda
Crea una clase Producto con nombre y precio. El precio no podrá ser negativo.

Define una constante de clase IVA.
Añade un método que devuelva el precio con IVA.
Utiliza una propiedad estática para contar cuántos productos se han creado.
Crea un método estático para consultar el contador.
Crea varios productos y comprueba que el contador pertenece a la clase y no a cada objeto.
Conceptos: encapsulación, constantes de clase, propiedades y métodos estáticos.*/

class Producto
{
    private static int $productosCreados = 0;
    public const IVA = 0.21;

    function __construct(private string $nombre, private float $precio)
    {
        if($precio < 0) {
            $this->precio = 0;
        }

        self::$productosCreados++;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio * (1 + self::IVA);
    }

    public static function getProductosCreados(): int
    {
        return self::$productosCreados;
    }

    public function __toString(): string
    {
        return $this->nombre . " - " .  number_format($this->getPrecio(), 2) . ' (IVA incluido)';
    }
}



