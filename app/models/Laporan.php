<?php
class Laporan {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Menyimpan data laporan baru ke database.
     */
    public function create($data) {
        $sql = "INSERT INTO laporan (user_id, nama_lengkap, umur, jenis_kelamin, ciri_khusus, daerah_hilang, kronologi, foto_path, ttd_path) 
                VALUES (:user_id, :nama_lengkap, :umur, :jenis_kelamin, :ciri_khusus, :daerah_hilang, :kronologi, :foto_path, :ttd_path)";

        $stmt = $this->pdo->prepare($sql);

        // Mengikat parameter untuk keamanan
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':nama_lengkap', $data['nama_lengkap']);
        $stmt->bindParam(':umur', $data['umur']);
        $stmt->bindParam(':jenis_kelamin', $data['jenis_kelamin']);
        $stmt->bindParam(':ciri_khusus', $data['ciri_khusus']);
        $stmt->bindParam(':daerah_hilang', $data['daerah_hilang']);
        $stmt->bindParam(':kronologi', $data['kronologi']);
        $stmt->bindParam(':foto_path', $data['foto_path']);
        $stmt->bindParam(':ttd_path', $data['ttd_path']);

        $stmt->execute();
        // Mengembalikan ID dari data yang baru saja dimasukkan
        return $this->pdo->lastInsertId();
    }

    /**
     * Mengambil data laporan berdasarkan ID-nya.
     */
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM laporan WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}