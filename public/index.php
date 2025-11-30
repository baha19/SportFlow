<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';

spl_autoload_register(function($class){
    $paths = [
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/' . $class . '.php',
    ];
    foreach ($paths as $p) {
        if (file_exists($p)) { require_once $p; return; }
    }
});

// URL format: index.php?url=controller/action/param1/param2
$url = $_GET['url'] ?? 'auth/login';
$urlParts = array_values(array_filter(explode('/', $url)));

$controllerName = ucfirst($urlParts[0]) . 'Controller';
$actionName     = $urlParts[1] ?? 'index';
$params         = array_slice($urlParts, 2);

// Check controller
if (!class_exists($controllerName)) {
    http_response_code(404);
    echo "Controller not found";
    exit;
}

$controller = new $controllerName;

// Check action
if (!method_exists($controller, $actionName)) {
    http_response_code(404);
    echo "Action not found";
    exit;
}

call_user_func_array([$controller, $actionName], $params);
