<?php
require_once __DIR__ . '/MenuHelper.php';

class ViewHelper {

    public static function getHeaderData() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $data = [
            'isLoggedIn' => isset($_SESSION['user']),
            'userName'   => $_SESSION['user']['name'] ?? '',
            'menuItems'  => [],
            'menuTitle'  => 'Mi Cuenta',
            'cartTotal'  => 0
        ];

        if ($data['isLoggedIn']) {
            $data['menuItems'] = MenuHelper::getMenu();

            if (isset($_SESSION['user']['roles'])) {
                foreach ($_SESSION['user']['roles'] as $rol) {
                    if ($rol['idrol'] == 1) { // 1 = Admin
                        $data['menuTitle'] = 'Panel de Administración';
                        break;
                    }
                }
            }
        }

        if (isset($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $qty) {
                $data['cartTotal'] += $qty;
            }
        }

        return $data;
    }
}