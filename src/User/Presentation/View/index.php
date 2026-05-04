<?php 
$success = \App\Common\Utils\SessionFlash::get('success'); 
$error = \App\Common\Utils\SessionFlash::get('error');
?>
<h1>Lista de Usuarios</h1>
<?php if ($success): ?> <p style="color: #55ff55;"><?= $success ?></p> <?php endif; ?>
<?php if ($error): ?> <p style="color: #ff5555;"><?= $error ?></p> <?php endif; ?>
<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u->getName()) ?></td>
            <td><?= htmlspecialchars($u->getEmail()) ?></td>
            <td><?= $u->getRole() ?></td>
            <td><?= $u->getStatus() ?></td>
            <td>
                <a href="?route=users.edit&id=<?= $u->getId() ?>">Editar</a> | 
                <a href="?route=users.delete&id=<?= $u->getId() ?>" style="color:red" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>