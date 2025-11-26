<?php
// Iniciamos sesión para leer posibles errores
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../templates/header.php'; 
// Nota: navbar.php no suele ir en la página de login para no distraer, 
// pero si quieres ponerlo, descomenta la línea de abajo:
// include __DIR__ . '/../../templates/navbar.php'; 
?>

<main class="log-reg-container">
    <section class="log-reg-wrapper">
        
        <form action="/TPFinal-MusicStore/controllers/UserController.php?action=login" method="POST">
            <h1>Iniciar Sesión</h1>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo htmlspecialchars($_SESSION['error']); 
                        unset($_SESSION['error']); // Borramos el error tras mostrarlo
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="background:#2ecc71; color:white; padding:10px; margin-bottom:20px; border-radius:5px; text-align:center;">
                    <?php 
                        echo htmlspecialchars($_SESSION['success']); 
                        unset($_SESSION['success']); 
                    ?>
                </div>
            <?php endif; ?>

            <div class="input-box">
                <input type="text" name="email" placeholder="Correo electrónico" required autocomplete="email">
                <img class="input-icon" src="/TPFinal-MusicStore/public/img/login-register/mail-icon.png" alt="email">
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Contraseña" required>
                <img class="input-icon" src="/TPFinal-MusicStore/public/img/login-register/password-icon.png" alt="password">
            </div>

            <div class="remember-forgot">
                <label>
                    <input type="checkbox" name="remember"> Recuérdame
                </label>
                <a href="#">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="btn-login">Entrar</button>

            <div class="register-link">
                <p>¿No tienes una cuenta?</p>
                <a href="/TPFinal-MusicStore/views/public/register.php">¡Regístrate!</a>
            </div>
        </form>

    </section>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>