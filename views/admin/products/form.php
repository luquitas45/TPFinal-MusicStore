<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Formulario</title>
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/styles.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/admin.css">
</head>
<body>

    <main class="admin-container">
        <div class="admin-header">
            <h1><?php echo $product ? 'Editar Instrumento' : 'Nuevo Instrumento'; ?></h1>
        </div>

        <div class="form-admin">
            <form action="/TPFinal-MusicStore/controllers/AdminProductController.php?action=save" method="POST">
                
                <input type="hidden" name="idproducto" value="<?php echo $product['idproducto'] ?? ''; ?>">

                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="pronombre" required 
                           value="<?php echo htmlspecialchars($product['pronombre'] ?? ''); ?>"
                           placeholder="Ej: Fender Stratocaster">
                </div>

                <div class="form-group">
                    <label>Descripción / Detalle:</label>
                    <textarea name="prodetalle" rows="5" required placeholder="Características del producto..."><?php echo htmlspecialchars($product['prodetalle'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Stock Inicial:</label>
                    <input type="number" name="procantstock" required min="0" 
                           value="<?php echo $product['procantstock'] ?? 0; ?>">
                </div>

                <div class="form-actions">
                    <a href="/TPFinal-MusicStore/controllers/AdminProductController.php?action=index" 
                       class="btn-action btn-delete" style="text-decoration:none; display:inline-block; padding:10px 20px;">Cancelar</a>
                    
                    <button type="submit" class="btn-new" style="border:none; cursor:pointer;">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>