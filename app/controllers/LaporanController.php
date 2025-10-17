<?php
require_once __DIR__ . '/../models/Laporan.php';
require_once __DIR__ . '/../../config/database.php';

class LaporanController {

    // Data statis untuk contoh chained combo box
    private $daerah = [
        "JATIM" => ["nama" => "Jawa Timur", "kab" => ["Surabaya", "Malang", "Jember", "Banyuwangi"]],
        "JATENG" => ["nama" => "Jawa Tengah", "kab" => ["Semarang", "Solo", "Magelang", "Pekalongan"]],
        "JABAR" => ["nama" => "Jawa Barat", "kab" => ["Bandung", "Bogor", "Bekasi", "Depok"]]
    ];

    public function __construct() {
        // Wajib login untuk mengakses controller ini
        if (!isset($_SESSION['user_id'])) {
            header('Location: http://orang-hilang.test/auth/login');
            exit();
        }
    }

    // Menampilkan halaman form input laporan
    public function create() {
        // Menyiapkan data provinsi untuk dikirim ke view
        $provinsi = [];
        foreach ($this->daerah as $key => $value) {
            $provinsi[$key] = $value['nama'];
        }
        require __DIR__ . '/../views/form_laporan.php';
    }

    // Endpoint yang dipanggil oleh AJAX untuk mendapatkan data kabupaten
    public function getKabupaten($provinsiId = '') {
        header('Content-Type: application/json');
        if (isset($this->daerah[$provinsiId])) {
            echo json_encode($this->daerah[$provinsiId]['kab']);
        } else {
            echo json_encode([]);
        }
    }

    // Memproses data dari form laporan yang dikirim
    public function save() {
        global $pdo;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // 1. Proses Upload Foto
            $foto_path = null;
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
                $target_dir = "public/uploads/";
                // Buat nama file unik berdasarkan waktu untuk menghindari duplikat
                $filename = time() . '_' . basename($_FILES["foto"]["name"]);
                $target_file = $target_dir . $filename;
                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                    $foto_path = $filename;
                }
            }

            // 2. Menyiapkan data untuk disimpan ke model
            $ciri_khusus = isset($_POST['ciri']) ? implode(', ', $_POST['ciri']) : 'Tidak ada';
            $daerah_hilang = $_POST['kabupaten'] . ', ' . $this->daerah[$_POST['provinsi']]['nama'];

            $data = [
                'user_id' => $_SESSION['user_id'],
                'nama_lengkap' => $_POST['nama_lengkap'],
                'umur' => $_POST['umur'],
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'ciri_khusus' => $ciri_khusus,
                'daerah_hilang' => $daerah_hilang,
                'kronologi' => $_POST['kronologi'],
                'foto_path' => $foto_path,
                'ttd_path' => $_POST['signature_data'] // Ambil data base64 dari canvas
            ];

            // 3. Simpan data ke database melalui model
            $laporanModel = new Laporan($pdo);
            $newId = $laporanModel->create($data);

            // 4. Arahkan ke halaman hasil (Form 4)
            header('Location: http://orang-hilang.test/laporan/show/' . $newId);
            exit();
        }
    }

    // Menampilkan detail laporan berdasarkan ID (Form 4)
    public function show($id) {
        global $pdo;
        $laporanModel = new Laporan($pdo);
        $laporan = $laporanModel->getById($id);

        if ($laporan) {
            require __DIR__ . '/../views/tampil_laporan.php';
        } else {
            echo "Laporan tidak ditemukan.";
        }
    }
}