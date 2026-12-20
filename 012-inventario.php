<?php
/*
### 2. **Sistema de Inventario**

Diseña una clase `Producto` con propiedades como `nombre`, `precio`, `stock` y `categoria`. 

Crea una clase `Inventario` que gestione un array de productos. Implementa métodos para:

- Agregar productos al inventario.
- Buscar un producto por nombre.
- Mostrar los productos con stock menor a un valor dado.
- Aplicar un descuento a todos los productos de una categoría específica.
*/

class Producto {
    public $nombre;
    public $precio;
    public $stock;
    public $categoria;

    public function __construct($nombre, $precio, $stock, $categoria) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->categoria = $categoria;
    }

    public function mostrarInfo() {
        return "Producto: " . $this->nombre .
               " | Precio: " . $this->precio .
               " | Stock: " . $this->stock .
               " | Categoría: " . $this->categoria;
    }
}

class Inventario {
    public $productos = [];

    public function agregarProducto($producto) {
        $this->productos[] = $producto;
        return "Producto " . $producto->nombre . " agregado al inventario";
    }

    // funcion buscar produto
    public function buscarProducto($nombre) {
        foreach ($this->productos as $producto) {
            if ($producto->nombre === $nombre) {
                return "Encontrado: " . $producto->mostrarInfo();
            }
        }

        return "No se encontró el producto " . $nombre;
    }

// funcion mostrar productos con stock menor a un valor dado
    public function productosStock($cantidad) {
        $resultado = "";
        $encontrados = false;

        foreach ($this->productos as $producto) {
            if ($producto->stock < $cantidad) {
                $resultado .= "- " . $producto->mostrarInfo() . "<br>";
                $encontrados = true;
            }
        }

        if ($encontrados === false) {
            return "No hay productos con stock menor a " . $cantidad;
        }

        return "Productos con stock menor a " . $cantidad . "<br>" . $resultado;
    }
} // <-- Aquí se cierra Inventario

/*
public function productosStock($cantidad) {
        $resultado = "";
        $encontrados = false;

        foreach ($this->productos as $producto) {
            if ($producto->stock < $cantidad) {
                $resultado .= "- " . $producto->mostrarInfo() . "\n";
                $encontrados = true;
            }
        }

        if (!$encontrados) {
            return "No hay productos con stock menor a " . $cantidad;
        }

        return "Productos con stock menor a " . $cantidad . ":\n" . $resultado;
    }
    
*/

$raton = new Producto("Ratón inalámbrico", 25, 8, "periferico");
$inventario = new Inventario();

echo "<pre>";
echo $inventario->agregarProducto($raton) . "\n";
echo $raton->mostrarInfo();
echo "</pre>";

//buscador de productos
echo $inventario->buscarProducto("Ratón inalámbrico") . "\n";
echo $inventario->productosStock(10) . "\n";
?>