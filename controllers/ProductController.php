<?php
// controllers/ProductController.php

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../config/config.php'; // Contiene $db (PDO)

class ProductController {
    private $model;

    public function __construct($db) {
        $this->model = new ProductModel($db);
    }

    public function showProducts() {
        $products = $this->model->getAll();

        $productsHtml = '';
        foreach ($products as $product) {
            $productsHtml .= '
            <div class="product-card">
                <h3>'. htmlspecialchars($product['pronombre']) .'</h3>
                <p>'. htmlspecialchars($product['prodetalle']) .'</p>
                <p>Stock: '. (int)$product['procantstock'] .'</p>
                <a href="#" class="btn">Add to cart</a>
            </div>';
        }

        // Include the view and pass the HTML
        include __DIR__ . '/../view/public/home.php';
    }
}

// Instantiate controller and show products
$controller = new ProductController($db);
$controller->showProducts();