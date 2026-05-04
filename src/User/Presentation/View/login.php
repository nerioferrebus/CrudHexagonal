<?php $error = \App\Common\Utils\SessionFlash::get('error'); ?>
<h1>Iniciar Sesión</h1>
<?php if ($error): ?> <p style="color: #ff5555;"><?= htmlspecialchars($error) ?></p> <?php endif; ?>
<form action="?route=auth.attempt" method="POST">
    <label>Email:</label>
    <input type="email" name="email" required>
    <label>Contraseña:</label>
    <input type="password" name="password" required>
    <button type="submit">Entrar</button>
</form>
<p>¿No tienes cuenta? <a href="?route=users.create">Regístrate aquí</a></p>