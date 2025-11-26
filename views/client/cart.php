<?php
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/navbar.php';
require_once __DIR__ . '/../../models/ProductModel.php';

$productModel = new ProductModel();
$cart = $_SESSION['carrito'] ?? [];
$totalGeneral = 0;
?>

<main class="main-content cart-wrapper">
    
    <h1 class="section-title">Tu Carrito de Compras</h1>

    <?php if (empty($cart)): ?>
        <div class="empty-cart">
            <img src="/TPFinal-MusicStore/public/img/shopping-cart.svg" alt="Vacio" class="empty-cart-img">
            <h3>Tu carrito está vacío</h3>
            <p>¡Agrega algunos instrumentos geniales!</p>
            <a href="/TPFinal-MusicStore/index.php" class="btn-shop">Ir a la Tienda</a>
        </div>
    
    <?php else: ?>
        <div class="cart-container">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio Unit.</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $idProducto => $cantidad): 
                        $prod = $productModel->getById($idProducto);
                        if (!$prod) continue;

                        // Cálculo de precio (Tu lógica original)
                        $precio = $prod['proprecio'] ?? ($prod['idproducto'] * 100 + 99);
                        $subtotal = $precio * $cantidad;
                        $totalGeneral += $subtotal;
                    ?>
                    <tr>
                        <td class="product-cell">
                            <strong><?php echo htmlspecialchars($prod['pronombre']); ?></strong>
                        </td>
                        <td>$<?php echo number_format($precio, 2); ?></td>
                        <td><?php echo $cantidad; ?></td>
                        <td>$<?php echo number_format($subtotal, 2); ?></td>
                        <td>
                            <a href="/TPFinal-MusicStore/controllers/CartController.php?action=remove&id=<?php echo $idProducto; ?>" 
                               class="btn-remove">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <h3>Total a Pagar: <span>$<?php echo number_format($totalGeneral, 2); ?></span></h3>
                
                <div class="cart-actions">
                    <a href="/TPFinal-MusicStore/controllers/CartController.php?action=clear" 
                       class="btn-clear">Vaciar Carrito</a>
                    
                    <form action="/TPFinal-MusicStore/controllers/PurchaseController.php?action=checkout" method="POST">
                        <button type="submit" class="btn-checkout">Confirmar Compra</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>