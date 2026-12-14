<?php

$productos = ["Producto A", "Producto B", "Producto C" ];
$precios = [100, 34, 46]

?>

<html>
    <style>
        .par {
            background-color:#ddd;
        }

        .impar {
            background-color:#aaa;
        }

        table td {
            padding: 10px;
        }

        table {
            width:80%;
            margin:0 auto;
            borde:1px solid black;
        }
        </style>
    <body>

    <table border="1" style="width: 100%;" >

    <?php 
    /*
        for ($i = 1; $i < 10 ; $i ++ ) {

        if ($i %2 == 0) {
            $class= "par";
        } else {
            $class= "impar";
        }
            echo "<tr class='".$class."'><td> Fila". $i . " </td></tr>";
        }
            */
    ?>

    </table>

    <table border="1">
        <thead>
            <th>Productos</th>
            <th>Precio</th>
        </thead>
        <?php
        for ($i= 0; $i < sizeof($productos); $i++ ) {
            echo "<tr> 
                    <td>". $productos [$i]. "</td>
                    <td>". $precios[$i]."</td>
                </tr>";
        }
        ?>
        <tr>
    </table>


    </body>


</html>