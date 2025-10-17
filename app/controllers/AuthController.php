<?php

require_once __DIR__ . '/../models/User.php'; 

require_once __DIR__ . '/../../config/database.php';
class AuthController {

    
    public function login() {
        require 'app/views/login.php';
    }

    
    public function register() {
        require 'app/views/register.php';
    }

    
    public function processRegister() {
        global $pdo; 
        $userModel = new User($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel->register($_POST['username'], $_POST['password']);
            
            header('Location: http://orang-hilang.test/auth/login');
            exit();
        }
    }

    
    public function processLogin() {
        global $pdo;
        $userModel = new User($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $userModel->login($_POST['username'], $_POST['password']);

            if ($user) {
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                header('Location: http://orang-hilang.test/laporan/create');
                exit();
            } else {
                
                header('Location: http://orang-hilang.test/auth/login');
                exit();
            }
        }
    }

    
    public function logout() {
        session_destroy();
        header('Location: http://orang-hilang.test/auth/login');
        exit();
    }
}