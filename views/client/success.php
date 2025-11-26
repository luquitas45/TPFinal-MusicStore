<?php 
include __DIR__ . '/../templates/header.php'; 
include __DIR__ . '/../templates/navbar.php'; 
?>

<main style="text-align: center; padding: 100px 20px;">
    <div style="background-color: #d4edda; color: #155724; padding: 40px; border-radius: 10px; display: inline-block; border: 1px solid #c3e6cb;">
        <h1 style="margin-top: 0;">¡Compra Exitosa! 🎉</h1>
        <p>Tu pedido ha sido registrado correctamente.</p>
        <p>El estado de tu compra es: <strong>Iniciada</strong></p>
        
        <br>
        <a href="/TPFinal-MusicStore/index.php" 
           style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
           Volver a la Tienda
        </a>
    </div>
</main>

<?php include __DIR__ . '/../templates/footer.php'; ?>