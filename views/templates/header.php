<?php
// 1. Delegamos toda la lógica al ViewHelper
require_once __DIR__ . '/../../util/ViewHelper.php';
$h = ViewHelper::getHeaderData(); // $h contendrá todos nuestros datos (header data)
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MUSICSHEET</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/styles.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/header.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/navbar.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/home.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/footer.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/cart.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/log-reg.css">
    <link rel="stylesheet" href="/TPFinal-MusicStore/public/css/history.css">
    
    <link rel="icon" type="image/png" href="">
</head>

<body>
    <header class="header">
        <a href="/TPFinal-MusicStore/index.php" class="logo">
            <img src="/TPFinal-MusicStore/public/img/electric-guitar.svg" alt="store Logo">
            <h2 class="company-name">MUSICSHEET</h2>
        </a>
        
        <nav class="header-nav">
            
            <li class="nav-item account-dropdown">
                <button class="account-btn">
                    <?php echo $h['isLoggedIn'] ? "Hola, " . htmlspecialchars($h['userName']) . " ▼" : "Cuenta ▼"; ?>
                </button>

                <div class="account-menu">
                    
                    <?php if ($h['isLoggedIn']): ?>
                        
                        <p class="dropdown-title"><?php echo $h['menuTitle']; ?></p>
                        <hr>

                        <?php if (empty($h['menuItems'])): ?>
                            <p class="dropdown-link">Sin opciones</p>
                        <?php else: ?>
                            <?php foreach ($h['menuItems'] as $item): ?>
                                <a href="<?php echo $item['medescripcion']; ?>" class="dropdown-link">
                                    <?php echo htmlspecialchars($item['menombre']); ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    <?php else: ?>
                        <a href="/TPFinal-MusicStore/views/public/login.php">
                            <button class="login-btn">Iniciar Sesión</button>
                        </a>
                        <p class="new-here">
                            ¿Nuevo aquí? 
                            <a href="/TPFinal-MusicStore/views/public/register.php">Crea tu cuenta</a>
                        </p>
                        <hr>
                        <a href="#" class="dropdown-link">Ver estado de orden</a>
                    <?php endif; ?>
                </div>
            </li>

            <a href="/TPFinal-MusicStore/views/client/cart.php" class="cart-link">
                <img src="/TPFinal-MusicStore/public/img/shopping-cart.svg" alt="Carrito" id="shopping-cart-logo">
                
                <?php if ($h['cartTotal'] > 0): ?>
                    <span class="cart-badge"><?php echo $h['cartTotal']; ?></span>
                <?php endif; ?>
            </a>
        </nav>
    </header>

    <script src="/TPFinal-MusicStore/public/js/header.js"></script>

</html>