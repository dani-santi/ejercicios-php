

<?php
/*

$nombre = 'Ana';
echo 'Bienvenido, ' . $nombre;
*/
?>


<html>
    <style>
        .par {
            background-color:#ffff;
            color:#000;
        }

        .impar {
            background-color:#000;
            color:#fff;
        }

        table td {
            padding: 10px;
            width:100px;
        }
        </style>
    <body>

    <table border="1" >

    <?php 
        for ($i = 0; $i < 8 ; $i ++ ) {

        if ($i %2 == 0) {
            $class= "par";
        } else {
            $class= "impar";
        }
            echo "<tr class='".$class."'> 
                    <td> Fila". $i . " </td>
                    <td>".$i."</td> 
                    <td>".$i."</td> 
                 </tr>";
        }
    ?>

    <?php
        
    ?>

    </table>


    </body>


</html>