<?php 
$error = \App\Common\Utils\SessionFlash::get('error'); 
$success = \App\Common\Utils\SessionFlash::get('success');
?>
<h1>Registro de Usuario</h1>
<?php if ($error): ?> <p style="color: #ff5555;"><?= htmlspecialchars($error) ?></p> <?php endif; ?>
<?php if ($success): ?> <p style="color: #55ff55;"><?= htmlspecialchars($success) ?></p> <?php endif; ?>
<form action="?route=users.store" method="POST">
    <label>Nombre:</label>
    <input type="text" name="name" required>
    <label>Email:</label>
    <input type="email" name="email" required>
    <label>Contraseña (min 8 caracteres):</label>
    <input type="password" name="password" required>
    <label>Rol:</label>
    <select name="role">
        <option value="regular">Regular</option>
        <option value="admin">Administrador</option>
    </select>
    <button type="submit">Crear Cuenta</button>
</form>