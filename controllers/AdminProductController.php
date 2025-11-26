<?php
require_once __DIR__ . '/../models/ProductModel.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class AdminProductController {
    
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

        $this->model = new ProductModel();
    }


    public function index() {
        $products = $this->model->getAllAdmin();
        require_once __DIR__ . '/../views/admin/products/index.php';
    }


    public function form() {
        $id = $_GET['id'] ?? null;
        $product = null;

        if ($id) {
            $product = $this->model->getById($id);
        }

        require_once __DIR__ . '/../views/admin/products/form.php';
    }


    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $id      = $_POST['idproducto'] ?? null;
            $nombre  = $_POST['pronombre'] ?? '';
            $detalle = $_POST['prodetalle'] ?? '';
            $stock   = $_POST['procantstock'] ?? 0;

            if ($id) {
                $this->model->update($id, $nombre, $detalle, $stock);
            } else {
                $this->model->create($nombre, $detalle, $stock);
            }

            header("Location: /TPFinal-MusicStore/controllers/AdminProductController.php?action=index");
            exit;
        }
    }


    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->delete($id);
        }
        header("Location: /TPFinal-MusicStore/controllers/AdminProductController.php?action=index");
        exit;
    }
}


if (isset($_GET['action'])) {
    $controller = new AdminProductController();

    switch ($_GET['action']) {
        // Vistas
        case 'index': $controller->index(); break;
        case 'form':  $controller->form();  break;
        
        // Acciones
        case 'save':   $controller->save();   break;
        case 'delete': $controller->delete(); break;
        
        default: echo "Acción no válida en AdminProduct."; break;
    }
}