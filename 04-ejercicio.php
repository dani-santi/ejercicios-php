<?php 
$compra = ["patatas", "pimientos", "huevos", "pan"];

//hacer lista de la comrpa

    echo "<ul>";

    foreach ($compra as $producto) {
        echo "<li>" . $producto . "</li>";
    }

    echo "</ul>";

?>
