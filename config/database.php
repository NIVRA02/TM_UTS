<?php
// Definisikan konstanta untuk koneksi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Password root di Laragon biasanya kosong
define('DB_NAME', 'db_orang_hilang');

// Buat koneksi menggunakan PDO (PHP Data Objects)
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set mode error PDO ke exception agar mudah di-debug
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Hentikan script dan tampilkan pesan error jika koneksi gagal
    die("ERROR: Koneksi database gagal. " . $e->getMessage());
}