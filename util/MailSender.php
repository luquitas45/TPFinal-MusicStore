<?php
require_once __DIR__ . '/../libs/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../libs/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailSender {

    public static function sendPurchaseConfirmation($userEmail, $userName, $orderId, $total) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            
            $mail->Username   = 'lucaseortiz45@gmail.com'; 
            
            $mail->Password   = 'cmvfkxsrezknskoy'; 
            
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('lucaseortiz45@gmail.com', 'MusicStore UNCo');
            $mail->addAddress($userEmail, $userName);

            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = "¡Compra Recibida! Orden #$orderId";
            
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; border: 1px solid #ccc; padding: 20px; border-radius: 10px;'>
                    <h2 style='color: #311D7E;'>¡Gracias por tu compra, $userName!</h2>
                    <p>Tu pedido ha sido registrado exitosamente.</p>
                    <div style='background: #f9f9f9; padding: 15px; margin: 20px 0;'>
                        <p><strong>Nro de Orden:</strong> #$orderId</p>
                        <p><strong>Total:</strong> $$total</p>
                    </div>
                    <p style='font-size: 12px; color: #777;'>MusicStore - TP Final</p>
                </div>
            ";
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}