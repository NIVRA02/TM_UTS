<?php
session_start(); 

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'auth/login';
$url = filter_var($url, FILTER_SANITIZE_URL);
$params = explode('/', $url);

$controllerName = !empty($params[0]) ? ucfirst($params[0]) . 'Controller' : 'AuthController';
$methodName = isset($params[1]) ? $params[1] : 'index';

$controllerFile = 'app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName;

    if (method_exists($controller, $methodName)) {
        unset($params[0], $params[1]);
        call_user_func_array([$controller, $methodName], $params);
    } else {
        die("Method '{$methodName}' tidak ditemukan.");
    }
} else {
    die("Controller '{$controllerName}' tidak ditemukan.");
}