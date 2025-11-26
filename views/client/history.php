<?php 
include __DIR__ . '/../templates/header.php'; 
include __DIR__ . '/../templates/navbar.php'; 
?>

<main class="main-content history-container">
    
    <h1 class="section-title">Mis Pedidos</h1>

    <?php if (empty($orders)): ?>
        <!-- ESTADO VACÍO -->
        <div class="empty-history">
            <div style="font-size: 4rem; margin-bottom: 10px;">📦</div>
            <h3>No tienes pedidos recientes</h3>
            <p>¡Explora nuestro catálogo y encuentra tu instrumento ideal!</p>
            <a href="/TPFinal-MusicStore/index.php" class="btn-shop">Ir a la Tienda</a>
        </div>

    <?php else: ?>
        
        <!-- TABLA DE PEDIDOS -->
        <div style="overflow-x: auto;"> <!-- Wrapper para que sea responsive en celular -->
            <table class="history-table">
                <thead>
                    <tr>
                        <th># Orden</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th style="text-align: center;">Comprobante</th> <!-- Columna Nueva -->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $ord): ?>
                    <tr>
                        <!-- ID de Compra -->
                        <td><strong>#<?php echo $ord['idcompra']; ?></strong></td>
                        
                        <!-- Fecha (Formateada d/m/Y) -->
                        <td><?php echo date('d/m/Y', strtotime($ord['cofecha'])); ?></td>
                        
                        <!-- Estado con Color Dinámico -->
                        <td>
                            <span class="badge state-<?php echo $ord['idcompraestadotipo']; ?>">
                                <?php echo strtoupper($ord['cetdescripcion']); ?>
                            </span>
                        </td>

                        <!-- Total -->
                        <td class="total-cell">
                            $<?php echo number_format($ord['total_estimado'] ?? 0, 2); ?>
                        </td>

                        <!-- BOTÓN DESCARGAR PDF -->
                        <td style="text-align: center;">
                            <a href="/TPFinal-MusicStore/controllers/PurchaseController.php?action=invoice&id=<?php echo $ord['idcompra']; ?>" 
                               target="_blank" 
                               title="Descargar Factura PDF"
                               style="text-decoration: none; font-size: 1.5rem; transition: transform 0.2s; display: inline-block;">
                               📄
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>