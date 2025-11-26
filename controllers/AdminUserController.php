<?php
require_once __DIR__ . '/../models/UserModel.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class AdminUserController {
    
    private $model;



    public function __construct() {
        $isAdmin = false;
        
        if (isset($_SESSION['user']['roles'])) {
            foreach ($_SESSION['user']['roles'] as $rol) {
                if ($rol['idrol'] == 1) { // 1 = Admin
                    $isAdmin = true; 
                    break; 
                }
            }
        }

        if (!$isAdmin) {
            header("Location: /TPFinal-MusicStore/index.php");
            exit;
        }

        $this->model = new UserModel();
    }

    public function index() {
        $users = $this->model->getAllUsers();
        require_once __DIR__ . '/../views/admin/users/index.php';
    }


    public function changeRole() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id  = $_POST['idusuario'];
            $rol = $_POST['idrol'];
            
            $this->model->updateRole($id, $rol);
        }
        
        header("Location: /TPFinal-MusicStore/controllers/AdminUserController.php?action=index");
        exit;
    }


    public function toggle() {
        $id = $_GET['id'] ?? null;
        $estado = $_GET['status'] ?? null;
        
        if ($id !== null && $estado !== null) {
            $this->model->toggleActive($id, $estado);
        }
        
        header("Location: /TPFinal-MusicStore/controllers/AdminUserController.php?action=index");
        exit;
    }
}


if (isset($_GET['action'])) {
    $controller = new AdminUserController();

    switch ($_GET['action']) {
        // Vistas
        case 'index':       $controller->index(); break;
        
        // Acciones
        case 'changeRole':  $controller->changeRole(); break;
        case 'toggle':      $controller->toggle(); break;
        
        default: echo "Acción no válida en AdminUser."; break;
    }
}