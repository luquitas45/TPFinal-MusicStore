<?php 
include __DIR__ . '/../templates/header.php'; 
include __DIR__ . '/../templates/navbar.php'; 

// Obtenemos datos actuales de la sesión para rellenar los inputs
$user = $_SESSION['user'];
?>

<main style="max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
    <h2 style="text-align: center;">Mi Perfil</h2>

    <form action="/TPFinal-MusicStore/controllers/UserController.php?action=updateProfile" method="POST">
        
        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold;">Nombre:</label>
            <input type="text" name="nombre" required 
                   value="<?php echo htmlspecialchars($user['name']); ?>"
                   style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold;">Email:</label>
            <input type="email" name="email" required 
                   value="<?php echo htmlspecialchars($user['email']); ?>"
                   style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display:block; font-weight:bold;">Nueva Contraseña:</label>
            <input type="password" name="password" placeholder="Dejar en blanco para no cambiar"
                   style="width: 100%; padding: 8px;">
            <small style="color: #666;">Solo llena esto si quieres cambiar tu clave.</small>
        </div>

        <button type="submit" 
                style="width: 100%; padding: 10px; background: #333; color: white; border: none; cursor: pointer;">
            Guardar Cambios
        </button>

    </form>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>