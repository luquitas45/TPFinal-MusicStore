<?php 
// Iniciamos sesión para poder leer mensajes de error del Controlador
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../templates/header.php'; 
?>

<main class="log-reg-container">
    <section class="log-reg-wrapper">
        
        <form action="/TPFinal-MusicStore/controllers/UserController.php?action=register" method="POST">
            <h1>Registrarse</h1>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo htmlspecialchars($_SESSION['error']); 
                        unset($_SESSION['error']); 
                    ?>
                </div>
            <?php endif; ?>

            <div class="input-box">
                <input type="text" name="username" placeholder="Nombre de usuario" required autocomplete="username">
                <img class="input-icon" src="/TPFinal-MusicStore/public/img/login-register/user-icon.png" alt="user">
            </div>

            <div class="input-box">
                <input type="email" name="email" placeholder="Correo electrónico" required autocomplete="email">
                <img class="input-icon" src="/TPFinal-MusicStore/public/img/login-register/mail-icon.png" alt="email">
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Contraseña" required>
                <img class="input-icon" src="/TPFinal-MusicStore/public/img/login-register/password-icon.png" alt="password">
            </div>

            <button type="submit" class="btn-login">Crear Cuenta</button>

            <div class="register-link">
                <p>¿Ya tienes una cuenta?</p>
                <a href="/TPFinal-MusicStore/views/public/login.php">¡Inicia sesión!</a>
            </div>
        </form>

    </section>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>