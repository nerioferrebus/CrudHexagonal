<?php $pageTitle = 'Bienvenido'; ?>
<?php require __DIR__ . '/layouts/header.php'; ?>

<div class="card welcome-box">
    <h1>🎉 ¡Bienvenido, <?= htmlspecialchars($_SESSION['auth']['name'] ?? 'Usuario') ?>!</h1>
    <p>Has ingresado correctamente al sistema de gestión de usuarios.</p>

    <div class="welcome-actions">
        <a href="?route=users.create" class="btn btn-success">✚ Registrar Usuario</a>
        <a href="?route=users.index" class="btn btn-primary">📃 Ver Usuarios</a>
        <a href="?route=auth.logout" class="btn btn-danger">Cerrar Sesión</a>
    </div>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>
