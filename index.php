<?php
// 1. Iniciar sesión globalmente
session_start();

// 2. Configuración básica
// Define la ruta base de tu proyecto por si la necesitas
define('BASE_PATH', __DIR__);

// 3. Enrutador Simple (Router)
// Verifica si la URL pide un controlador específico (?controller=algo)
// Si no pide nada, asume que queremos ir al 'Home'.
$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'Home';
$actionName     = isset($_GET['action'])     ? $_GET['action']     : 'index';

// Formateamos el nombre: "home" se convierte en "HomeController"
$controllerClassName = ucfirst($controllerName) . 'Controller';

// Ruta del archivo del controlador
$controllerFile = __DIR__ . '/controllers/' . $controllerClassName . '.php';

// 4. Verificar y Cargar
if (file_exists($controllerFile)) {
    require_once $controllerFile;

    // Verificar si la clase existe dentro del archivo
    if (class_exists($controllerClassName)) {
        $controller = new $controllerClassName();

        // Verificar si la función (método) existe
        if (method_exists($controller, $actionName)) {
            // EJECUTAR LA ACCIÓN
            $controller->$actionName();
        } else {
            echo "Error: La acción '$actionName' no existe en el controlador.";
        }
    } else {
        echo "Error: La clase '$controllerClassName' no se encuentra.";
    }
} else {
    // Si el archivo no existe, mostramos un error 404 o redirigimos al Home por defecto
    echo "Error: No se encuentra el archivo del controlador: $controllerFile";
    // Opcional: require_once __DIR__ . '/views/404.php';
}