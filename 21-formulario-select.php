<?php
/* combina un input de nombre con un select,
(te inventas el nombre de tres talleres),
radio button de nivel :
inicial
intermedio
avanzado
 y checkbox de tecnologias:
 HTML
 CSS
 JavaScript
 PHP

 Utiliza tres arraysdiferentes y un foreach independientes
 para cada grupo.

 Envia los datos mediante POST,
 muestra un resumen y conserva las elecciones
 */
?>

<?php

$talleres = ["PHP", "Laravel", "Git"];
$niveles = ["inicial", "intermedio", "avanzado"];
$tecnologias = ["HTML", "CSS", "JavaScript", "PHP"];

$nombre = $_POST["nombre"] ?? "";
$tallerSel = $_POST["taller"] ?? "";
$nivelSel = $_POST["nivel"] ?? "";
$tecSel = $_POST["tecnologias"] ?? [];
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscripción a talleres</title>
</head>
<body>
    <h3>Inscripción a talleres</h3>

    <form method="POST" action="">
        <p>
            <label for="nombre">Nombre:</label><br>
            <input type="text" id="nombre" name="nombre">
        </p>
        <!--
        Taller:
    <select name="taller">
        <?php /*foreach ($talleres as $t): ?>
            <option value="<?= $t ?>" <?= $t === $tallerSel ? "selected" : "" ?>><?= $t ?></option>
        <?php endforeach; */?>
    </select><br><br>
        -->

        <p>
            <label for="taller">Taller:</label><br>
            <select id="taller" name="taller">
                <?php foreach ($talleres as $taller): ?>
                <option value=""><? = $taller ?>" <?= $taller === $tallerSel ? "selected": "" ?>><?= $taller ?></option>
                <?php endforeach; ?>

                <option value="Desarrollo Web">Desarrollo Web</option>
                <option value="Bases de Datos">Bases de Datos</option>
                <option value="Git y Terminal">Git y Terminal</option>
            </select>
        </p>

        <p>
            <span>Nivel:</span><br>
            <label><input type="radio" name="nivel" value="Inicial"> Inicial</label><br>
            <label><input type="radio" name="nivel" value="Intermedio"> Intermedio</label><br>
            <label><input type="radio" name="nivel" value="Avanzado"> Avanzado</label>
        </p>

        <p>
            <span>Tecnologías:</span><br>
            <label><input type="checkbox" name="tecnologias[]" value="HTML"> HTML</label><br>
            <label><input type="checkbox" name="tecnologias[]" value="CSS"> CSS</label><br>
            <label><input type="checkbox" name="tecnologias[]" value="JavaScript"> JavaScript</label><br>
            <label><input type="checkbox" name="tecnologias[]" value="PHP"> PHP</label>
        </p>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
