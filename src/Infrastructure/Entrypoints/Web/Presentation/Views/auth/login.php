<?php $pageTitle = 'Iniciar Sesión'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="card" style="max-width: 440px; margin: 60px auto;">
    <h2>🔐 Iniciar Sesión</h2>

    <form method="POST" action="?route=authenticate">
        <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" placeholder="tu@correo.com" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">Iniciar Sesión</button>
    </form>

    <p style="text-align:center; margin-top:18px; font-size:0.88rem; color:#7f8c8d;">
        ¿No tienes cuenta? <a href="?route=users.create" style="color:#3498db;">Regístrate aquí</a>
    </p>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
