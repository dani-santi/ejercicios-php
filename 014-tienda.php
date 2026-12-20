<?php
/*
### 5. **Sistema de Tienda Virtual**

Implementa clases para representar un carrito de compras:

- `Producto` con propiedades como `nombre`, `precio` y `cantidad`.
- `Carrito` que tenga un array de productos y métodos para:
    - Agregar productos.
    - Eliminar productos.
    - Calcular el total de la compra.
    - Aplicar un cupón de descuento.
*/

class Producto {
    public $nombre;
    public $precio;
    public $cantidad;

    public function __construct($nombre, $precio, $cantidad) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->cantidad = $cantidad;
    }
}

class Carrito {
    public $productos = [];

    public function agregarProducto($producto) {
        $this->productos[] = $producto;
        return "Producto  '" . $producto->nombre . "' añadido al carrito.";
    }

    public function calcularTotal() {
        $total = 0;

        foreach ($this->productos as $producto) {
            $total = $total + ($producto->precio * $producto->cantidad);
        }

        return $total;
    }

    public function aplicardescuento($porcentaje) {
        $total = $this->calcularTotal();

        if ($total <= 0) {
            return "El carrito esta vacío, no se puede aplicar descuento";
        }

        if ($porcentaje <= 0 || $porcentaje > 100) {
            return "Porcentaje de cupón NO válido";
        }

        $descuento = $total * ($porcentaje / 100);
        $totalFinal = $total - $descuento;

        return "Cupón del " . $porcentaje . "% aplicado. Total con descuento: " . $totalFinal . " €";
    }

    public function eliminarProducto($nombre) {
        foreach ($this->productos as $indice => $producto) {
            if (strtolower($producto->nombre) === strtolower($nombre)) {
                unset($this->productos[$indice]);
                $this->productos = array_values($this->productos);
                return "El producto " .$nombre . " eliminado del carrito";
            }
        }

        return "El producto " . $nombre . " no está en el carrito";
    }
}

$p1 = new Producto ("Teclado", 25, 3); // 50
$p2 = new Producto ("Ratón", 15, 2);  // 15
$p3 = new Producto ("Disco duro", 90, 2); // 90

$carrito = new Carrito();

echo "<pre>";
echo $carrito->agregarProducto($p1) . "\n";
echo $carrito->agregarProducto($p2) . "\n";
echo $carrito->agregarProducto($p3) . "\n";
echo "Total: " . $carrito->calcularTotal() . " €\n";
echo $carrito->aplicardescuento(10) . "\n";
echo "</pre>";

//pruebas eliminar producto
echo $carrito->eliminarProducto("Teclado") . "<br>";
echo $carrito->eliminarProducto("Pantalla") . "<br>";
echo "Nuevo total: " . $carrito->calcularTotal() . " €\n";
?>


<?php
///ORIENTACION DE COMO PODEMOS PLANTEAR LA TIENDA
/*

### 5. **Sistema de Tienda Virtual**

Implementa clases para representar un carrito de compras:

- `Producto` con propiedades como `nombre`, `precio` y `cantidad`.

- `Carrito` que tenga un array de productos y métodos para:

    - Agregar productos.

    - Eliminar productos.

    - Calcular el total de la compra.

    - Aplicar un cupón de descuento.

*/


/*
class Producto{

    public $nombre;

    public $precio;

    public $cantidad;



    public function __construct($nombre, $precio, $cantidad){

        if(trim($nombre) === "" OR $precio <= 0 OR $cantidad <= 0){

            return false;

        }

        $this->nombre = $nombre;

        $this->precio = $precio;

        $this->cantidad = $cantidad;

    }

    

}



class Carrito{

    public $productos = array();



    public function addCarrito($producto){}



    public function eliminarCarrito($producto){

        // Está el producto que quiero borrar en el carrito?

        // Si está, eliminar el producto del array

    }





    public function calcularTotal(){

        // Recorrer el array de productos

        // Acumulando precios en el total

    }





    public function aplicarDescuento($descuento){

        // Descuento debe estar entre 0 y 1

        // Calcular el total

        // Aplicar el descuento al total

    }

}
*/
?>