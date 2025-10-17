<?php
session_start(); // Memulai sesi untuk fitur login

// Router sederhana untuk mengarahkan URL ke controller yang tepat
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'auth/login';
$url = filter_var($url, FILTER_SANITIZE_URL);
$params = explode('/', $url);

// Menentukan nama Controller dan Method dari URL
$controllerName = !empty($params[0]) ? ucfirst($params[0]) . 'Controller' : 'AuthController';
$methodName = isset($params[1]) ? $params[1] : 'login'; // Default method adalah login

$controllerFile = 'app/controllers/' . $controllerName . '.php';

// Memeriksa apakah file controller ada
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName;

    // Memeriksa apakah method di dalam controller ada
    if (method_exists($controller, $methodName)) {
        // Menghapus controller dan method dari array, menyisakan parameter
        unset($params[0], $params[1]);
        // Memanggil method dengan sisa parameter
        call_user_func_array([$controller, $methodName], $params);
    } else {
        die("Method '{$methodName}' tidak ditemukan di controller '{$controllerName}'.");
    }
} else {
    die("Controller '{$controllerName}' tidak ditemukan. Pastikan file ada di: {$controllerFile}");
}