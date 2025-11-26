<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Productos</title>
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/styles.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/admin.css"> </head>
<body>
    
    <?php include __DIR__ . '/../../templates/navbar.php'; ?> <main class="admin-container">
        <div class="admin-header">
            <h1>Gestión de Productos</h1>
            <a href="/TPFinal-MusicStore/controllers/AdminProductController.php?action=form" class="btn-new">
                + Nuevo Producto
            </a>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Instrumento</th>
                        <th>Detalle</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                    <tr>
                        <td>#<?php echo $prod['idproducto']; ?></td>
                        
                        <td>
                            <strong><?php echo htmlspecialchars($prod['pronombre']); ?></strong>
                        </td>
                        
                        <td><?php echo substr(htmlspecialchars($prod['prodetalle']), 0, 40) . '...'; ?></td>
                        
                        <td>
                            <?php if ($prod['procantstock'] == 0): ?>
                                <span class="badge bg-red">Agotado</span>
                            <?php elseif ($prod['procantstock'] < 5): ?>
                                <span class="badge bg-orange"><?php echo $prod['procantstock']; ?> (Bajo)</span>
                            <?php else: ?>
                                <span class="badge bg-green"><?php echo $prod['procantstock']; ?></span>
                            <?php endif; ?>
                        </td>
                        
                        <td class="actions-cell">
                            <a href="/TPFinal-MusicStore/controllers/AdminProductController.php?action=form&id=<?php echo $prod['idproducto']; ?>" 
                               class="btn-action btn-edit">Editar</a>
                            
                            <a href="/TPFinal-MusicStore/controllers/AdminProductController.php?action=delete&id=<?php echo $prod['idproducto']; ?>" 
                               class="btn-action btn-delete"
                               onclick="return confirm('¿Eliminar este producto?');">Borrar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 20px;">
            <a href="/TPFinal-MusicStore/index.php">← Volver a la Tienda</a>
        </div>
    </main>

</body>
</html>