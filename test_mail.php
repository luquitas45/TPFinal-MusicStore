<?php
// Incluimos el enviador
require_once __DIR__ . '/util/MailSender.php';

echo "<h1>Probando envío de correo...</h1>";

// Datos falsos para probar
$emailDestino = 'lucaseortiz45@gmail.com'; // PON TU CORREO PERSONAL AQUÍ PARA VER SI LLEGA
$nombre = 'Tester Lucas';
$orden = 999;
$total = 1500;

if (MailSender::sendPurchaseConfirmation($emailDestino, $nombre, $orden, $total)) {
    echo "<h2 style='color:green'>¡ÉXITO! El correo se envió.</h2>";
} else {
    echo "<h2 style='color:red'>FALLO. Mira el error arriba.</h2>";
}
?>