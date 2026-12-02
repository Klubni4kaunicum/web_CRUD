<?php

define('BASE_URL', '/web/');

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = 'localhost';
$dbname = 'adopting_db';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

// автозагрузчик
spl_autoload_register(function ($className) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$routes = require __DIR__ . '/routes.php';
$route = $_GET['route'] ?? '';
$routeFound = false;

// ищем подходящий путь
foreach ($routes as $pattern => $controllerAndAction) {
    if (preg_match($pattern, $route, $match)) {
        $routeFound = true;
        break;
    }
}

// отработка при нахождении/ненахождении
if ($routeFound) {
    array_shift($match); 
    $controllerName = $controllerAndAction[0];
    $actionName = $controllerAndAction[1];
    $controller = new $controllerName($pdo);
    $controller->$actionName(...$match);
} 
else {
    http_response_code(404);
    echo "<h1>404 - Страница не найдена</h1>";
}