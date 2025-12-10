<?php
require_once 'config/database.php';

// Автозагрузка классов
function autoload($className) {
    $paths = [
        'controllers/' . $className . '.php',
        'models/' . $className . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
}

spl_autoload_register('autoload');

// Обработка ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Маршрутизация
$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Преобразуем название контроллера
$controllerName = ucfirst($controller) . 'Controller';

if (class_exists($controllerName)) {
    $controllerInstance = new $controllerName();
    
    if (method_exists($controllerInstance, $action)) {
        if ($id !== null) {
            $controllerInstance->$action($id);
        } else {
            $controllerInstance->$action();
        }
    } else {
        // Если метод не найден, показываем главную
        require 'views/home.php';
    }
} else {
    // Если контроллер не найден, показываем главную
    require 'views/home.php';
}
?>