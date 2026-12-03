<main class="carrito">
    <h1>Tu carrito</h1>

    <?php if (isset($_GET['error'])): ?>
        <p>No se ha podido guardar el pedido. Inténtalo de nuevo.</p>
    <?php endif; ?>

    <?php if (empty($lineas)): ?>
        <p>Tu carrito está vacío.</p>
        <a href="?controller=carta">Ver la carta</a>
    <?php else: ?>

        <?php foreach ($lineas as $l): ?>
            <div class="linea-carrito">
                <h3><?= htmlspecialchars($l['producto']->getNombre(), ENT_QUOTES, 'UTF-8') ?></h3>

                <?php foreach ($l['quitados'] as $q): ?>
                    <p>Sin <?= htmlspecialchars($q->getNombre(), ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>

                <?php foreach ($l['extras'] as $e): ?>
                    <p>+ <?= htmlspecialchars($e->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                       (<?= number_format($e->getPrecioExtra(), 2, ',', '.') ?> €)</p>
                <?php endforeach; ?>

                <p>
                    <?= $l['cantidad'] ?> x <?= number_format($l['precio_unitario'], 2, ',', '.') ?> €
                    = <strong><?= number_format($l['subtotal'], 2, ',', '.') ?> €</strong>
                </p>

                <form method="post" action="?controller=carrito&action=eliminar">
                    <input type="hidden" name="clave" value="<?= htmlspecialchars($l['clave'], ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </div>
        <?php endforeach; ?>

        <div class="resumen-carrito">
            <p>Base imponible: <?= number_format($base, 2, ',', '.') ?> €</p>
            <p>IVA (<?= iva * 100 ?>%): <?= number_format($cuotaIva, 2, ',', '.') ?> €</p>
            <p><strong>Total: <?= number_format($total, 2, ',', '.') ?> €</strong></p>

            <?php if (isset($_SESSION['usuario_id'])): ?>
                <form method="post" action="?controller=carrito&action=finalizar">
                    <button type="submit">Finalizar pedido</button>
                </form>
            <?php else: ?>
                <p>Inicia sesión para finalizar tu pedido.</p>
                <a href="?controller=usuario&action=login">Iniciar sesión</a>
            <?php endif; ?>

            <a href="?controller=carta">Seguir comprando</a>
        </div>

    <?php endif; ?>
</main>