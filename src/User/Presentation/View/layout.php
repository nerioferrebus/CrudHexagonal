<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Hexagonal - <?= $title ?? 'Inicio' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <nav>
        <strong>Hexagonal App</strong> |
        <?php if (\App\Common\Security\AuthSession::isLogged()): ?>
            <a href="?route=home">Inicio</a> |
            <?php if (\App\Common\Security\AuthSession::isAdmin()): ?>
                <a href="?route=users.index">Gestionar Usuarios</a> |
            <?php endif; ?>
            <a href="?route=auth.logout">Salir (<?= htmlspecialchars($_SESSION['auth']['name']) ?>)</a>
        <?php else: ?>
            <a href="?route=auth.login">Login</a> |
            <a href="?route=users.create">Registrarse</a>
        <?php endif; ?>
    </nav>
    <hr>
    <main>
        <?php include $viewPath; ?>
    </main>
</body>
</html>