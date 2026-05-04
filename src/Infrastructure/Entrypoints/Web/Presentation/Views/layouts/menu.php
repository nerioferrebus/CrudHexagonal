<!-- layouts/menu.php — Menú dinámico según estado de sesión -->
<nav class="navbar">
    <a href="?route=home" class="navbar-brand">📋 Gestión de Usuarios</a>

    <div class="navbar-links">
        <?php if (isset($_SESSION['auth'])): ?>
            <!-- USUARIO AUTENTICADO -->
            <span class="navbar-user">👤 <?= htmlspecialchars($_SESSION['auth']['name']) ?></span>
            <a href="?route=users.create">✚ Registrar</a>
            <a href="?route=users.index">📃 Listar</a>
            <a href="?route=auth.logout" class="btn-logout">Cerrar Sesión</a>
        <?php else: ?>
            <!-- USUARIO NO AUTENTICADO -->
            <a href="?route=auth.login">Iniciar Sesión</a>
            <a href="#">Recuperar Contraseña</a>
        <?php endif; ?>
    </div>
</nav>
