<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/database.php';

class AuthController {

    public function login() {
        require __DIR__ . '/../views/login.php';
    }

    public function register() {
        // Kirim pesan error ke view jika ada
        $error_message = isset($_SESSION['error']) ? $_SESSION['error'] : null;
        unset($_SESSION['error']); // Hapus pesan setelah ditampilkan
        require __DIR__ . '/../views/register.php';
    }

    public function processRegister() {
        global $pdo;
        $userModel = new User($pdo);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $registration_success = $userModel->register($_POST['username'], $_POST['password']);

            if ($registration_success) {
                // Jika berhasil, arahkan ke halaman login
                header('Location: http://orang-hilang.test/auth/login');
                exit();
            } else {
                // Jika gagal (kemungkinan username sudah ada), simpan pesan error di session
                $_SESSION['error'] = 'Registrasi gagal! Username mungkin sudah digunakan.';
                // Arahkan kembali ke halaman registrasi
                header('Location: http://orang-hilang.test/auth/register');
                exit();
            }
        }
    }

    // ... (method processLogin dan logout tetap sama) ...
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