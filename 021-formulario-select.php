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
$talleres = ["Wordpress", "Bootstrap", "Git"];
$niveles = ["básico", "intermedio", "avanzado"];
$tecnologias = ["HTML", "CSS", "JavaScript", "PHP"];

$nombre = trim($_POST["nombre"] ?? "");
$tallerSel = $_POST["taller"] ?? "";
$nivelSel = $_POST["nivel"] ?? "";
$tecSel = $_POST["tecnologias"] ?? [];
?>

<?php //ERRORES
/*
$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($nombre === "") {
        $errores[] = "Debes escribir tu nombre";
    }

    if ($tallerSel === "") {
        $errores[] = "Debes seleccionar un taller";
    }

    if ($nivelSel === "") {
        $errores[] = "Debes elegir un nivel";
    }

    if (empty($tecSel)) {
        $errores[] = "Debes marcar al menos una tecnología";
    }
}
    */
?>

<form method="POST">
    <h2>Formulario</h2>
    Nombre: <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"><br><br>

    Taller: <!--TALLER-->
    <select name="taller">
        <option value="">--Selecciona un taller --</option>
        <?php foreach ($talleres as $tallerElegido) : ?>
            <option value="<?php echo $tallerElegido; ?>" <?php echo $tallerElegido === $tallerSel ? "selected" : ""; ?>><?php echo $tallerElegido; ?></option>
        <?php endforeach; ?>
    </select><br><br>

    Nivel: <!--NIVEL-->
    <?php foreach ($niveles as $nivelElegido) : ?>
        <label>
            <input type="radio" name="nivel" value="<?php echo $nivelElegido; ?>" <?php echo $nivelElegido === $nivelSel ? "checked" : ""; ?>>
            <?php echo $nivelElegido; ?>
        </label>
    <?php endforeach; ?><br><br>

    Tecnologías: <!--TECNOLOGIA-->
    <?php foreach ($tecnologias as $tecnoElegida): ?>
        <label>
            <input type="checkbox" name="tecnologias[]" value="<?php echo $tecnoElegida ?>" <?php echo in_array($tecnoElegida, $tecSel) ? "checked" : ""; ?>>
            <?php echo $tecnoElegida ?>
        </label>
    <?php endforeach; ?><br><br>


    <button type="submit">Enviar</button>
    <hr>
</form>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

<?php /* //REVISION ERRORES
    if (!empty($errores)): ?>
            <h3>Revisa tu formulario</h3>
            <?php foreach ($errores as $error) : ?>
            <p><?php echo htmlspecialchars($error); ?></p>
    <?php endforeach; */ ?>

  
    <?php // else: ?>

        <h2>Resumen</h2>
        <p>Nombre: <?php echo $nombre !== "" ? htmlspecialchars($nombre) : "No has rellenado el campo Nombre"; ?></p>
        <p>Taller: <?php echo $tallerSel !== "" ? htmlspecialchars($tallerSel) : "No has seleccionado ningún taller"; ?></p>
        <p>Nivel: <?= $nivelSel !== "" ? htmlspecialchars($nivelSel) : "No has seleccionado Nivel" ?></p>
        <p>Tecnología: <?= !empty($tecSel) ? htmlspecialchars(implode(", " , $tecSel)) : "No has seleccionado ninguna tecnología"; ?> </p>

    <?php endif; ?>

 <?php // endif; ?>
