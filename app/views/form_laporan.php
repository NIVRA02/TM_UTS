<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Laporan Orang Hilang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #signature-pad { border: 1px solid #ccc; cursor: crosshair; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Lapor Hilang</a>
    <div class="ms-auto">
      <ul class="navbar-nav">
        <li class="nav-item">
          <span class="nav-link">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="http://orang-hilang.test/auth/logout">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4 mb-5">
    <h2>Formulir Laporan Orang Hilang</h2>
    <p>Silakan isi data di bawah ini dengan selengkap-lengkapnya.</p>

    <form id="laporanForm" action="http://orang-hilang.test/laporan/save" method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="provinsi" class="form-label">Provinsi</label>
                <select class="form-select" id="provinsi" name="provinsi" required>
                    <option value="">Pilih Provinsi</option>
                    <?php foreach ($provinsi as $key => $value): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="kabupaten" class="form-label">Kabupaten/Kota</label>
                <select class="form-select" id="kabupaten" name="kabupaten" required disabled>
                    <option>Pilih Provinsi Dahulu</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama Lengkap Orang Hilang</label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
        </div>
        <div class="mb-3">
            <label for="umur" class="form-label">Perkiraan Umur (Tahun)</label>
            <input type="number" class="form-control" id="umur" name="umur" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki" required>
                <label class="form-check-label" for="laki">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan">
                <label class="form-check-label" for="perempuan">Perempuan</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Ciri Khusus (bisa pilih lebih dari satu)</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="ciri[]" value="Memakai Kacamata">
                <label class="form-check-label">Memakai Kacamata</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="ciri[]" value="Tahi Lalat di Pipi">
                <label class="form-check-label">Tahi Lalat di Pipi</label>
            </div>
             <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="ciri[]" value="Rambut Ikal">
                <label class="form-check-label">Rambut Ikal</label>
            </div>
        </div>

        <div class="mb-3">
            <label for="kronologi" class="form-label">Kronologi Kejadian</label>
            <textarea class="form-control" id="kronologi" name="kronologi" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Upload Foto Terakhir (JPG, PNG)</label>
            <input class="form-control" type="file" id="foto" name="foto" accept="image/png, image/jpeg" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanda Tangan Pelapor</label><br>
            <canvas id="signature-pad" width="400" height="200"></canvas><br>
            <button type="button" class="btn btn-secondary btn-sm mt-2" id="clear-signature">Hapus Tanda Tangan</button>
            <input type="hidden" name="signature_data" id="signature_data">
        </div>

        <button type="submit" class="btn btn-primary w-100">Kirim Laporan</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- AJAX Chained Combo ---
    const provinsiSelect = document.getElementById('provinsi');
    const kabupatenSelect = document.getElementById('kabupaten');

    provinsiSelect.addEventListener('change', function() {
        const provinsiId = this.value;
        kabupatenSelect.disabled = true;
        kabupatenSelect.innerHTML = '<option>Memuat...</option>';

        if (provinsiId) {
            fetch('http://orang-hilang.test/laporan/getKabupaten/' + provinsiId)
                .then(response => response.json())
                .then(data => {
                    kabupatenSelect.innerHTML = '<option value="">Pilih Kabupaten/Kota</option>';
                    data.forEach(kab => {
                        kabupatenSelect.innerHTML += `<option value="${kab}">${kab}</option>`;
                    });
                    kabupatenSelect.disabled = false;
                })
                .catch(error => console.error('Error:', error));
        } else {
            kabupatenSelect.innerHTML = '<option>Pilih Provinsi Dahulu</option>';
        }
    });

    // --- Canvas Signature Pad ---
    const canvas = document.getElementById('signature-pad');
    const ctx = canvas.getContext('2d');
    let drawing = false;

    function getMousePos(canvasDom, mouseEvent) {
        const rect = canvasDom.getBoundingClientRect();
        return {
            x: mouseEvent.clientX - rect.left,
            y: mouseEvent.clientY - rect.top
        };
    }

    canvas.addEventListener('mousedown', (e) => {
        drawing = true;
        const pos = getMousePos(canvas, e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    });

    canvas.addEventListener('mouseup', () => { drawing = false; });
    canvas.addEventListener('mouseout', () => { drawing = false; });

    canvas.addEventListener('mousemove', (e) => {
        if (!drawing) return;
        const pos = getMousePos(canvas, e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    });

    document.getElementById('clear-signature').addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    // --- Form Submission ---
    document.getElementById('laporanForm').addEventListener('submit', function() {
        // Ubah canvas menjadi data URL dan masukkan ke input tersembunyi
        const dataUrl = canvas.toDataURL('image/png');
        document.getElementById('signature_data').value = dataUrl;
    });
});
</script>
</body>
</html>