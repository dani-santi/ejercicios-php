
<?php

$productos = ["teclado", "Ratón", "Monitor", "Impresora" ];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header>
        <h1>TechStore</h1>
        <p>Catálogo de productos tecnológicos</p>
    </header>

    <main>
        <section class="catalogo">
    <?php
    $numeroProductos = count($productos);

    for ($i = 0; $i < $numeroProductos; $i++) {
        echo "<article class='tarjeta'>
                <h3>" . $productos[$i] . "</h3>
                <p>Producto disponible en nuestro catálogo.</p>
                <button>Comprar</button>
              </article>";
    }
    ?>
</section>

    </main>

    <footer>
        <p>TechStore &copy; 2026</p>
    </footer>

</body>
</html>