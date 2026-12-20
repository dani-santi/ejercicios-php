

<div class="producto">
    <span class="categoria"><?php echo $categoria; ?></span>

    <div class="imagen-producto" style="background-image: url('https://picsum.photos/800/600?random=<?php echo rand(1, 1000); ?>');">
        
    </div>

    <h2 class="nombre"><?php echo $nombre; ?></h2>

    <p class="descripcion">
        <?php echo $descripcion; ?>
    </p>

    <p class="precio"><?php echo $precio; ?></p>
</div>