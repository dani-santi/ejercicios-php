

<?php
/*

$nombre = 'Ana';
echo 'Bienvenido, ' . $nombre;
*/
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
        </style>
    <body>

    <table border="1" style="width: 100%;" >

    <?php 
        for ($i = 1; $i < 10 ; $i ++ ) {

        if ($i %2 == 0) {
            $class= "par";
        } else {
            $class= "impar";
        }
            echo "<tr class='".$class."'><td> Fila". $i . " </td></tr>";
        }
    ?>

    </table>


    </body>


</html>