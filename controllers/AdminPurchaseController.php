<?php
require_once __DIR__ . '/../models/PurchaseModel.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class AdminPurchaseController {
    
    private $model;

    public function __construct() {
        $isAdmin = false;
        
        if (isset($_SESSION['user']) && isset($_SESSION['user']['roles'])) {
            foreach ($_SESSION['user']['roles'] as $rol) {
                if ($rol['idrol'] == 1) {
                    $isAdmin = true;
                    break;
                }
            }
        }

        if (!$isAdmin) {
            header("Location: /TPFinal-MusicStore/index.php");
            exit;
        }

        $this->model = new PurchaseModel();
    }

    public function index() {
        $orders = $this->model->getAllOrders();
        require_once __DIR__ . '/../views/admin/purchases/index.php';
    }

    public function nextState() {
        $idCompra = $_GET['id'] ?? null;
        $estadoActual = $_GET['estado'] ?? null;

        if ($idCompra && $estadoActual) {
            $nuevoEstado = $estadoActual + 1; 
            
            if ($nuevoEstado <= 3) {
                $this->model->cambiarEstado($idCompra, $nuevoEstado);
            }
        }
        
        header("Location: /TPFinal-MusicStore/controllers/AdminPurchaseController.php?action=index");
        exit;
    }


    public function cancel() {
        $idCompra = $_GET['id'] ?? null;
        
        if ($idCompra) {
            $this->model->cambiarEstado($idCompra, 4);
        }
        
        header("Location: /TPFinal-MusicStore/controllers/AdminPurchaseController.php?action=index");
        exit;
    }
}


if (isset($_GET['action'])) {
    $controller = new AdminPurchaseController();

    switch ($_GET['action']) {
        // Vistas
        case 'index':  $controller->index(); break;
        
        // Acciones
        case 'next':   $controller->nextState(); break;
        case 'cancel': $controller->cancel();    break;
        
        default: echo "Acción no válida en AdminPurchase."; break;
    }
}