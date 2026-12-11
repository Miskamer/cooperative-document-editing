<?php
require __DIR__ . '/vendor/autoload.php';

session_start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

$routes = [
    '' => ['controller' => 'MainController', 'action' => 'index'],
    'main' => ['controller' => 'MainController', 'action' => 'index'],
    'login'  => ['controller' => 'AuthController',   'action' => 'login'],
    'logout' => ['controller' => 'AuthController',   'action' => 'logout'],
    'editor' => ['controller' => 'EditorController', 'action' => 'index'],
    'editor/save'=> ['controller' => 'EditorController', 'action' => 'save'],
    'upload' => ['controller' => 'FileController', 'action' => 'upload'],
    'files' => ['controller' => 'FileController', 'action' => 'myFiles'],
    'files/delete' => ['controller' => 'FileController', 'action' => 'delete'],
    'files/download'=> ['controller' => 'FileController',   'action' => 'download']
];

if (array_key_exists($uri, $routes)) {
    $route = $routes[$uri];
    $controllerClass = 'App\\Controllers\\' . $route['controller'];

    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        $action = $route['action'];

        if (method_exists($controller, $action)) {
            $controller -> $action();
        } else {
            http_response_code(404);
            echo "Ошибка 404: Метод контроллера не найден";
        }
    } else {
        http_response_code(404);
        echo "Ошибка 404: Контроллер не найден";
    }
} else {
    http_response_code(404);
    echo "Ошибка 404: Страница не найдена";
}