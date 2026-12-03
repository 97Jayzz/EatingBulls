<main class="container my-5">
    <h1>Crear cuenta</h1>

    <?php if (!empty($errores)): ?>
        <ul class="text-danger">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="?controller=usuario&action=registro">

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($datos['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($datos['email'], ENT_QUOTES, 'UTF-8') ?>" required>

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <label for="password2">Repite la contraseña</label>
        <input type="password" id="password2" name="password2" required>

        <label for="telefono">Teléfono (opcional)</label>
        <input type="tel" id="telefono" name="telefono" value="<?= htmlspecialchars($datos['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <label for="direccion">Dirección (opcional)</label>
        <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($datos['direccion'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <label for="fecha_nacimiento">Fecha de nacimiento (opcional)</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= htmlspecialchars($datos['fecha_nacimiento'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Crear cuenta</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="?controller=usuario&action=login">Inicia sesión</a></p>
</main>