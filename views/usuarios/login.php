<main class="container my-5">
    <h1>Iniciar Sesión</h1>

    <?php if ($error !== null): ?>
        <p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?> </p>
    <?php endif; ?>

    <form method="post" action="?controller=usuario&action=login">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Entrar</button>

    </form>

    <p>¿No tienes cuenta? <a href="?controller=usuario&action=registro">Regístrate</a></p>
</main>