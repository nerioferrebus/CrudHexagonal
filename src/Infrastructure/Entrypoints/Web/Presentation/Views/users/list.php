<?php $pageTitle = 'Lista de Usuarios'; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>📃 Lista de Usuarios</h2>

    <?php if (empty($users)): ?>
        <p style="color:#7f8c8d; text-align:center; padding:20px 0;">No hay usuarios registrados aún.</p>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user->id) ?></td>
                            <td><?= htmlspecialchars($user->name) ?></td>
                            <td><?= htmlspecialchars($user->email) ?></td>
                            <td><?= htmlspecialchars($user->role) ?></td>
                            <td>
                                <?php
                                    $status = strtolower($user->status);
                                    $badgeClass = match($status) {
                                        'active'   => 'badge-active',
                                        'pending'  => 'badge-pending',
                                        'inactive' => 'badge-inactive',
                                        default    => 'badge-pending'
                                    };
                                ?>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= htmlspecialchars($user->status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
