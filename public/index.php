<?php
chdir(dirname(__DIR__));
require_once 'core/bootstrap.php';
use App\Controllers\BaseController;
use App\Core\Router;
$appConfig = require 'config/app.config.php';

$router = new Router($appConfig['routes']);
$arrController = $router->dispatch();

$pdoConn = App\DB\DbFactory::create(require 'config/database.php');
$conn = $pdoConn->getConnection();

$controllerClass = $arrController[0];
$controllerMethod = $arrController[1];
$controllerParams = $arrController[2] ?? [];
$controller = new $controllerClass($conn);

if (method_exists($controller, $controllerMethod)) {
    $controller->$controllerMethod(...$controllerParams);
} else {
    throw new \Exception("Method $controllerMethod not found in controller $controllerClass");
}

if ($controller instanceof BaseController) {
    $controller->display();
} else {
    throw new \Exception("Controller must be an instance of BaseController");
}