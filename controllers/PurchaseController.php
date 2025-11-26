<?php
require_once __DIR__ . '/../models/PurchaseModel.php';
require_once __DIR__ . '/../util/MailSender.php';

// Iniciamos sesión si hace falta
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class PurchaseController {
    
    private $model;


    public function __construct() {
        $this->model = new PurchaseModel();
    }


    public function checkout() {
        $this->checkAuth();

        if (empty($_SESSION['carrito'])) {
            header("Location: /TPFinal-MusicStore/index.php");
            exit;
        }

        $idUsuario = $_SESSION['user']['id'];
        $carrito = $_SESSION['carrito'];

        $idCompra = $this->model->finalizarCompra($idUsuario, $carrito);

        if ($idCompra) {
            $userEmail = $_SESSION['user']['email'];
            $userName  = $_SESSION['user']['name'];
            
            MailSender::sendPurchaseConfirmation($userEmail, $userName, $idCompra, " (Ver detalle en web)");

            unset($_SESSION['carrito']);
            header("Location: /TPFinal-MusicStore/views/client/success.php");
            exit;

        } else {
            echo "Hubo un error al procesar su compra. Intente nuevamente.";
        }
    }


    public function history() {
        $this->checkAuth();

        $idUsuario = $_SESSION['user']['id'];
        $orders = $this->model->getOrdersByUserId($idUsuario);

        require_once __DIR__ . '/../views/client/history.php';
    }


    private function checkAuth() {
        if (!isset($_SESSION['user'])) {
            header("Location: /TPFinal-MusicStore/views/public/login.php");
            exit;
        }
    }


    public function downloadInvoice() {
        $this->checkAuth();
        
        $idCompra = $_GET['id'] ?? null;
        
        if ($idCompra) {
            $data = $this->model->getOrderDetails($idCompra);
            

            if ($data['header']['usmail'] !== $_SESSION['user']['email']) {
                die("Acceso denegado.");
            }

            require_once __DIR__ . '/../util/PdfGenerator.php';
            PdfGenerator::generateInvoice($data);
            exit;
        }
    }

}


if (isset($_GET['action'])) {
    $controller = new PurchaseController();

    switch ($_GET['action']) {
        case 'checkout': $controller->checkout(); break;
        case 'history':  $controller->history();  break;
        case 'invoice':  $controller->downloadInvoice(); break;
        
        default: 
            header("Location: /TPFinal-MusicStore/index.php");
            break;
    }
}