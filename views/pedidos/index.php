<main class="pedidos">
    <h1>Mis pedidos</h1>

    <?php if (empty($pedidos)): ?>
        <p>Todavía no has hecho ningún pedido.</p>
        <a href="?controller=carta">Ver la carta</a>
    <?php else: ?>

        <?php foreach ($pedidos as $p): ?>
            <section class="pedido">
                <h2>Pedido #<?= $p['id'] ?> · <?= htmlspecialchars($p['fecha_pedido'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p>Estado: <?= htmlspecialchars($p['estado'], ENT_QUOTES, 'UTF-8') ?></p>

                <?php foreach ($p['lineas'] as $l): ?>
                    <div class="linea-pedido">
                        <strong><?= $l['cantidad'] ?> x <?= htmlspecialchars($l['nombre_producto'], ENT_QUOTES, 'UTF-8') ?></strong>
                        (<?= number_format($l['subtotal'], 2, ',', '.') ?> €)

                        <?php foreach ($l['ingredientes'] as $ing): ?>
                            <p>
                                <?= $ing['accion'] === 'quitado' ? 'Sin' : '+' ?>
                                <?= htmlspecialchars($ing['nombre_ingrediente'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <p><strong>Total: <?= number_format($p['total'], 2, ',', '.') ?> €</strong></p>
            </section>
        <?php endforeach; ?>

    <?php endif; ?>
</main>