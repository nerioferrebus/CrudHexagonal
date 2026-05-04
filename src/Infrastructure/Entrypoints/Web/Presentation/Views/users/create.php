<?php $pageTitle = 'Registrar Usuario'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="card" style="max-width: 520px; margin: 30px auto;">
    <h2>✚ Registrar Nuevo Usuario</h2>

    <form method="POST" action="?route=users.store">
        <div class="form-group">
            <label for="name">Nombre Completo</label>
            <input type="text" id="name" name="name" placeholder="Juan Pérez" required>
        </div>

        <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" placeholder="juan@correo.com" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres" required>
        </div>

        <div class="form-group">
            <label for="role">Rol</label>
            <select id="role" name="role">
                <option value="regular">Regular</option>
                <option value="admin">Administrador</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success" style="width:100%;">Registrar Usuario</button>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
