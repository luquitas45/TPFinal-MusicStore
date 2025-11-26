<?php
require_once __DIR__ . '/../models/ProductModel.php';

class HomeController {

    public function index() {
        $productModel = new ProductModel();
        
        $products = $productModel->getAll();

        require_once __DIR__ . '/../views/public/home.php';
    }


    public function contact() {
        require_once __DIR__ . '/../views/public/contact.php';
    }


    public function about() {
        require_once __DIR__ . '/../views/public/about.php';
    }
}



if (isset($_GET['action'])) {
    $controller = new HomeController();

    switch ($_GET['action']) {
        case 'index':   $controller->index();   break;
        case 'contact': $controller->contact(); break;
        case 'about':   $controller->about();   break;
        default:        $controller->index();   break;
    }
}