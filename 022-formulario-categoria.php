<?php
$categorias = [
    "informatica" => "Informática",
    "telefonia" => "Telefonía",
    "audio" => "Imagen y sonido"
];

$categoria = $_POST["categoria"] ?? "";
$categoria = is_string($categoria) ? trim($categoria) : "";
?>

<form method="post">
    <select name="categoria">
        <?php foreach ($categorias as $codigo => $etiqueta): ?>
            <option value="<?= htmlspecialchars($codigo) ?>"
                <?= $categoria === $codigo ? "selected" : "" ?>>
                <?= htmlspecialchars($etiqueta) ?>
            </option>
        <?php endforeach; ?>
    </select>
   <button>Elegir</button>
</form>

<?php if (isset($categorias[$categoria])): ?>
    <p>Elegiste <?= htmlspecialchars($categorias[$categoria]) ?></p>
<?php endif; ?>