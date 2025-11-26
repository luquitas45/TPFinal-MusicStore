<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class CartController {


    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $idProducto = $_POST['idproducto'] ?? null;

            if ($idProducto) {
                if (!isset($_SESSION['carrito'])) {
                    $_SESSION['carrito'] = [];
                }

                if (isset($_SESSION['carrito'][$idProducto])) {
                    $_SESSION['carrito'][$idProducto]++;
                } else {
                    $_SESSION['carrito'][$idProducto] = 1;
                }
            }

            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit;
        }
    }


    public function remove() {
        $idProducto = $_GET['id'] ?? null;

        if ($idProducto && isset($_SESSION['carrito'][$idProducto])) {
            unset($_SESSION['carrito'][$idProducto]);
        }

        header("Location: /TPFinal-MusicStore/views/client/cart.php");
        exit;
    }


    public function clear() {
        unset($_SESSION['carrito']);
        header("Location: /TPFinal-MusicStore/index.php");
        exit;
    }
}



if (isset($_GET['action'])) {
    $controller = new CartController();

    switch ($_GET['action']) {
        // Acciones del carrito
        case 'add':    $controller->add();    break;
        case 'remove': $controller->remove(); break;
        case 'clear':  $controller->clear();  break;
        
        default: echo "Acción no válida en Cart."; break;
    }
}