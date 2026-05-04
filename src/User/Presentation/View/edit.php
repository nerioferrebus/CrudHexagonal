<?php
// Supongamos que el index.php nos pasa una variable $user (el modelo de dominio)
use App\Common\Utils\SessionFlash;
$error = SessionFlash::get('error');
?>
<!DOCTYPE html>
<html>
<head><title>Editar Usuario</title></head>
<body>
    <h1>Editar Usuario: <?= htmlspecialchars($user->getName()) ?></h1>
    
    <?php if ($error): ?> <p style="color:red"><?= $error ?></p> <?php endif; ?>

    <form action="/public/index.php?route=users.update" method="POST">
        <input type="hidden" name="id" value="<?= $user->getId() ?>">
        
        <label>Nombre:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user->getName()) ?>"><br>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user->getEmail()) ?>"><br>
        
        <label>Rol:</label>
        <select name="role">
            <option value="regular" <?= $user->getRole() === 'regular' ? 'selected' : '' ?>>Regular</option>
            <option value="admin" <?= $user->getRole() === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select><br>

        <button type="submit">Actualizar Datos</button>
    </form>
    <a href="/public/index.php?route=users.index">Volver al listado</a>
</body>
</html>