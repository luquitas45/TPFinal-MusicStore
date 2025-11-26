<?php
include __DIR__ . '/../templates/header.php';
include __DIR__ . '/../templates/navbar.php';
?>

<main class="main-content">
    <section class="hero">
        <div class="hero-background"></div>
        <div class="overlay"></div>
        <div class="content">
            <h1>Bienvenido a MUSICSHEET</h1>
            <p>Music store numero uno en todo el pais!</p>
            <p>Tu instrumento te esta esperando...</p>
        </div>
    </section>

    <div class="separator"></div>

    <h2 class="titles">Categorías Populares</h2>
    <section class="categories-container">
        <div class="category-card">
            <div class="category-card-img">
                <img src="/TPFinal-MusicStore/public/img/guitar-categories.webp" alt="Guitarras">
            </div>
            <div class="category-card-content"><h3>Guitarras</h3></div>
        </div>
        <div class="category-card">
            <div class="category-card-img">
                <img src="/TPFinal-MusicStore/public/img/bass-categories.webp" alt="Bajos">
            </div>
            <div class="category-card-content"><h3>Bajos</h3></div>
        </div>
        <div class="category-card">
            <div class="category-card-img">
                <img src="/TPFinal-MusicStore/public/img/keyboard-categories.webp" alt="Teclados">
            </div>
            <div class="category-card-content"><h3>Teclados</h3></div>
        </div>
        <div class="category-card">
            <div class="category-card-img">
                <img src="/TPFinal-MusicStore/public/img/drum-categories.webp" alt="Batería">
            </div>
            <div class="category-card-content"><h3>Batería</h3></div>
        </div>
    </section>

    <h2 class="titles">Ofertas imperdibles</h2>
    <section class="deals-container">

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <p>No hay productos disponibles por el momento.</p>
            </div>
        <?php else: ?>

            <?php foreach ($products as $prod): ?>
                <div class="product-card">
                    <div class="product-card-img">
                        <img src="/TPFinal-MusicStore/public/img/deals/<?php echo $prod['proimagen'] ?? 'default-instrument.png'; ?>" 
                             alt="<?php echo htmlspecialchars($prod['pronombre']); ?>"
                             onerror="this.src='/TPFinal-MusicStore/public/img/deals/guitar-deals.png'"> 
                    </div>
                    
                    <div class="product-card-content">
                        <h4 class="brand">MUSIC STORE</h4> 
                        
                        <h3 class="prouct-name" title="<?php echo htmlspecialchars($prod['pronombre']); ?>">
                            <?php echo htmlspecialchars($prod['pronombre']); ?>
                        </h3>
                        
                        <p style="font-size: 0.8rem; color: #666; margin-bottom: 10px;">
                            <?php echo htmlspecialchars(substr($prod['prodetalle'], 0, 50)) . '...'; ?>
                        </p>

                        <?php if ($prod['procantstock'] < 5): ?>
                            <small style="color: #e74c3c; font-weight: bold;">¡Últimos <?php echo $prod['procantstock']; ?>!</small>
                        <?php endif; ?>

                        <h2 class="price">$<?php echo number_format($prod['proprecio'] ?? ($prod['idproducto']*100+99), 2); ?></h2>
                        
                        <form action="/TPFinal-MusicStore/controllers/CartController.php?action=add" method="POST" style="margin-top: auto;">
                            <input type="hidden" name="idproducto" value="<?php echo $prod['idproducto']; ?>">
                            
                            <?php if (isset($_SESSION['user'])): ?>
                                <button type="submit" class="add-to-cart-btn">Agregar al carrito</button>
                            <?php else: ?>
                                <a href="/TPFinal-MusicStore/views/public/login.php" class="add-to-cart-btn" style="text-align: center;">
                                    Login para comprar
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
        
    </section>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>