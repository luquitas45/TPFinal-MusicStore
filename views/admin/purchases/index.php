<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestión de Compras</title>
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/styles.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/admin.css">
</head>
<body>
    
    <main class="admin-container">
        
        <header class="admin-header-nav">
            <h3>Panel de Compras</h3>
            <div>
                <a href="/TPFinal-MusicStore/controllers/AdminProductController.php?action=index" class="admin-link">Ir a Productos</a>
                <a href="/TPFinal-MusicStore/index.php" class="admin-link">Volver a la Tienda</a>
            </div>
        </header>

        <h1>Monitor de Compras</h1>

        <?php if (empty($orders)): ?>
            <div class="alert alert-info" style="text-align:center; padding:30px; background:#f9f9f9;">
                <p>No hay compras registradas en el sistema.</p>
            </div>
        <?php else: ?>
            
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Estado Actual</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td>#<?php echo $ord['idcompra']; ?></td>
                                <td><?php echo $ord['cofecha']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($ord['usnombre']); ?></strong><br>
                                    <small style="color:#777;"><?php echo htmlspecialchars($ord['usmail']); ?></small>
                                </td>
                                
                                <td>
                                    <span class="badge state-<?php echo $ord['idcompraestadotipo']; ?>">
                                        <?php echo strtoupper($ord['cetdescripcion']); ?>
                                    </span>
                                </td>

                                <td class="actions-cell">
                                    <?php if ($ord['idcompraestadotipo'] == 1): ?>
                                        <a href="/TPFinal-MusicStore/controllers/AdminPurchaseController.php?action=next&id=<?php echo $ord['idcompra']; ?>&estado=1" 
                                           class="btn-action btn-next">Aceptar Pedido</a>
                                    
                                    <?php elseif ($ord['idcompraestadotipo'] == 2): ?>
                                        <a href="/TPFinal-MusicStore/controllers/AdminPurchaseController.php?action=next&id=<?php echo $ord['idcompra']; ?>&estado=2" 
                                           class="btn-action btn-next">Enviar Pedido</a>
                                    <?php endif; ?>

                                    <?php if ($ord['idcompraestadotipo'] < 3): ?>
                                        <a href="/TPFinal-MusicStore/controllers/AdminPurchaseController.php?action=cancel&id=<?php echo $ord['idcompra']; ?>" 
                                           class="btn-action btn-cancel"
                                           onclick="return confirm('¿Seguro que quieres cancelar? Se devolverá el stock.');">
                                           Cancelar
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </main>

</body>
</html>