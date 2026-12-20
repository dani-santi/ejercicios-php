<?php

$productos = ["Teclado", "Ratón", "Monitor", "Impresora"];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de productos</title>
    <link rel="stylesheet" href="tienda-estilos.css">
</head>
<body>

    <header>
        <h1>TechStore</h1>
        <p>Catálogo de productos tecnológicos</p>
    </header>

    <main>
        <section class="catalogo">

            <?php
            // Tarjeta 1
            $categoria = "Informática";
            $nombre = $productos[0]; // "teclado" (o escribe el texto que quieras)
            $descripcion = "Teclado mecánico con iluminación RGB, conexión USB y teclas de alta precisión.";
            $precio = "49,99 €";
            require 'tienda-tarjeta.php';

            // Tarjeta 2
            $categoria = "Informática";
            $nombre = $productos[1]; // "Ratón"
            $descripcion = "Ratón ergonómico con sensor óptico de alta precisión.";
            $precio = "24,99 €";
            require 'tienda-tarjeta.php';

            // Tarjeta 3
            $categoria = "Informática";
            $nombre = $productos[2]; // "Ratón"
            $descripcion = "XIAOMI Monitor 27 Pulgadas, FHD 144Hz, Free Sync, IPS";
            $precio = "84,99 €";
            require 'tienda-tarjeta.php';
            ?>

        </section>
    </main>

    <footer>
        <p>TechStore &copy; 2026</p>
    </footer>

</body>
</html>