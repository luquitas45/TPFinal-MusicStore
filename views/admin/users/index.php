<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Usuarios</title>
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/styles.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/admin.css">
</head>
<body>
    
    <main class="admin-container">
        <div class="admin-header">
            <h1>Gestión de Usuarios</h1>
            <a href="/TPFinal-MusicStore/index.php">Volver al Inicio</a>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Estado</th>
                        <th>Rol Actual</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): 
                        $isBanned = !empty($user['usdeshabilitado']);
                    ?>
                    <tr>
                        <td>#<?php echo $user['idusuario']; ?></td>
                        
                        <td>
                            <strong><?php echo htmlspecialchars($user['usnombre']); ?></strong><br>
                            <small><?php echo htmlspecialchars($user['usmail']); ?></small>
                        </td>
                        
                        <td>
                            <?php if ($isBanned): ?>
                                <span class="badge bg-red">Bloqueado</span>
                            <?php else: ?>
                                <span class="badge bg-green">Activo</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <form action="/TPFinal-MusicStore/controllers/AdminUserController.php?action=changeRole" method="POST">
                                <input type="hidden" name="idusuario" value="<?php echo $user['idusuario']; ?>">
                                <select name="idrol" onchange="this.form.submit()" style="padding:5px; border-radius:4px;">
                                    <option value="1" <?php echo $user['idrol'] == 1 ? 'selected' : ''; ?>>Admin</option>
                                    <option value="2" <?php echo $user['idrol'] == 2 ? 'selected' : ''; ?>>Cliente</option>
                                </select>
                            </form>
                        </td>

                        <td>
                            <?php if ($isBanned): ?>
                                <a href="/TPFinal-MusicStore/controllers/AdminUserController.php?action=toggle&id=<?php echo $user['idusuario']; ?>&status=1" 
                                   class="btn-action btn-new">Desbloquear</a>
                            <?php else: ?>
                                <a href="/TPFinal-MusicStore/controllers/AdminUserController.php?action=toggle&id=<?php echo $user['idusuario']; ?>&status=0" 
                                   class="btn-action btn-delete"
                                   onclick="return confirm('¿Seguro?');">Bloquear</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>