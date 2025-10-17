<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Mendaftarkan user baru, dengan pengecekan duplikat username.
     * Mengembalikan true jika berhasil, false jika gagal (misal: username sudah ada).
     */
    public function register($username, $password) {
        // Langkah 1: Cek apakah username sudah ada
        $stmt_check = $this->pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt_check->execute([$username]);
        if ($stmt_check->fetch()) {
            // Jika fetch() mengembalikan sesuatu, artinya username sudah ada
            return false;
        }

        // Langkah 2: Jika tidak ada, lanjutkan proses insert
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt_insert = $this->pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        return $stmt_insert->execute([$username, $hashed_password]);
    }

    /**
     * Mencari user berdasarkan username dan memverifikasi password.
     */
    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
