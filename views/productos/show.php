<main class="main-detalle"> 
    <section class="section-detalle">
        <!--Imagen banner supongo q irá aqui, ha de tener gradiente -->
        <div class="banner">
            <img src="<?= htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <!--css grid q envuelve a las dos columnas -->
       <div class="contenido-detalle">

           <!--Parte izquierda -->
           <div class="col-izq">
               <div class="fila-dorsal">
                   <h1><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></h1>
                   <!-- Imagen dorsal ejemplo en caso de que tenga -->
                </div>
                <!--imagen 2 de la hambruguesa sale diferente en la de abajo no banner-->
                <img class="img-detalle" src="<?= htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>">
                
            </div>
            
            <!--Parte derecha -->
            <div class="col-der">
                <h3>Ingredientes</h3>
                <!-- En caso de que si ponga los dos botones -->
                
                <p class="descripcion-detalle"><?= htmlspecialchars($producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>
                <!-- CAJA -->
                <form method="post" action="?controller=carrito&action=add">
    <input type="hidden" name="producto_id" value="<?= (int) $producto->getId() ?>">

    <?php if (!empty($incluidos) || !empty($adicionales)): ?>
        <div class="caja-extras">
            <h2>Extras</h2>

            <div class="grid-extras">
                <?php foreach ($incluidos as $ing): ?>
                    <label>
                        <input type="checkbox" name="quitar[]" value="<?= (int) $ing->getId() ?>">
                        Sin <?= htmlspecialchars($ing->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                    </label>
                <?php endforeach; ?>

                <?php foreach ($adicionales as $ing): ?>
                    <label>
                        <input type="checkbox" name="extras[]" value="<?= (int) $ing->getId() ?>">
                        <?= htmlspecialchars($ing->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                        (+<?= number_format((float) $ing->getPrecioExtra(), 2, ',', '.') ?> €)
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <label for="cantidad">Cantidad</label>
    <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="20">

    <div class="total-detalle">
        <p>TOTAL:
            <?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €
        </p>
        <button type="submit"> Añadir al carrito</button>
    </div>
</form>
            </div>
        </div> 
        </section>
</main>