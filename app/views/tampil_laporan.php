<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Lapor Hilang</a>
    <div class="ms-auto">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="http://orang-hilang.test/laporan/create">Buat Laporan Baru</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="http://orang-hilang.test/auth/logout">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h3>Laporan Berhasil Dibuat!</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <p><strong>Foto Orang Hilang</strong></p>
                    <img src="http://orang-hilang.test/public/uploads/<?php echo htmlspecialchars($laporan['foto_path']); ?>" class="img-fluid rounded shadow-sm" alt="Foto Orang Hilang">
                </div>
                <div class="col-md-8">
                    <h4>Detail Laporan</h4>
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th style="width: 30%;">ID Laporan</th>
                                <td>#<?php echo htmlspecialchars($laporan['id']); ?></td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td><?php echo htmlspecialchars($laporan['nama_lengkap']); ?></td>
                            </tr>
                            <tr>
                                <th>Umur</th>
                                <td><?php echo htmlspecialchars($laporan['umur']); ?> Tahun</td>
                            </tr>
                             <tr>
                                <th>Jenis Kelamin</th>
                                <td><?php echo htmlspecialchars($laporan['jenis_kelamin']); ?></td>
                            </tr>
                            <tr>
                                <th>Daerah Hilang</th>
                                <td><?php echo htmlspecialchars($laporan['daerah_hilang']); ?></td>
                            </tr>
                            <tr>
                                <th>Ciri-ciri Khusus</th>
                                <td><?php echo htmlspecialchars($laporan['ciri_khusus']); ?></td>
                            </tr>
                             <tr>
                                <th>Kronologi</th>
                                <td><?php echo nl2br(htmlspecialchars($laporan['kronologi'])); ?></td>
                            </tr>
                            <tr>
                                <th>Tanda Tangan Pelapor</th>
                                <td><img src="<?php echo $laporan['ttd_path']; ?>" alt="TTD" style="width: 150px; border: 1px solid #eee;"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer text-muted">
            Laporan dibuat pada: <?php echo date('d F Y H:i', strtotime($laporan['created_at'])); ?>
        </div>
    </div>
</div>
</body>
</html>