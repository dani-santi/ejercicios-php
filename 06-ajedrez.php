<html>
<head>
    <style>
        .par {
            background-color: #ffffff;
            color: #000;
        }

        .impar {
            background-color: #000000;
            color: #fff;
        }

        table td {
            padding: 10px;
            width: 50px;
            height: 50px; /* Añadido para que sean cuadrados */
        }
    </style>
</head>
<body>

    <table border="1" cellspacing="0">
    <?php 
        // Bucle 1: Crea las 8 filas ($i)
        for ($fila = 0; $fila < 8; $fila++) {
            echo "<tr>";

            // Bucle 2: Crea las 8 columnas ($colmn) dentro de cada fila
            for ($colmn = 0; $colmn < 8; $colmn++) {
                
                // Sumamos fila + columna para alternar el color
                if (($fila + $colmn) % 2 == 0) {
                    $class = "par";
                } else {
                    $class = "impar";
                }

                // Ponemos la clase en el <td> y lo dejamos vacío para que no salga texto
                echo "<td class='" . $class . "'></td>";
            }

            echo "</tr>";
        }
    ?>
    </table>

</body>
</html>
