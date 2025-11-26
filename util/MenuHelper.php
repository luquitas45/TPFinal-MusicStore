<?php
require_once __DIR__ . '/../models/MenuModel.php';

class MenuHelper {
    

    public static function getMenu() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user']) || !isset($_SESSION['user']['roles'])) {
            return [];
        }

        $menuModel = new MenuModel();
        return $menuModel->getMenuForRoles($_SESSION['user']['roles']);
    }
}