<header class="header">

    <!--LOGO -->
    <div class="header-logo">
        <a href="<?php echo url; ?>">
            <img src="img/logoEatingBulls.svg" alt="Eating Bulls">
        </a>
    </div>

<!-- NAVEGACIÓN Y CARRITO -->
    <div class="header-right">

        <nav class="header-nav">
            <a href="<?php  echo url; ?>?controller=carta">Menu</a>
            <a href="https://maps.app.goo.gl/k1iCUHiPpU4aWuZs7" target="_blank">Ubicació</a>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <span class="header-saludo">Hola, <?= htmlspecialchars($_SESSION['nombre_user'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="<?php echo url; ?>?controller=pedido">Mis pedidos</a>
                <a href="<?php echo url; ?>?controller=usuario&action=logout">Cerrar sesión</a>
            <?php else: ?>
                <a href="<?php echo url ?>?controller=usuario&action=login">Iniciar sesión</a>
            <?php endif; ?>
        </nav>

<!-- CARRITO -->
    <div class="header-cart">
        <a href="?controller=carrito">
            <img src="img/icons/carrito.svg" alt="">
            <span>Carrito</span>
        </a>
    </div>
</div>
 </header>