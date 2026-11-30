<?php
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Konservasi Energi rafa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
    <div class="card auth-card" style="max-width:480px;">
        <div class="auth-logo"><i class="bi bi-person-plus-fill"></i></div>
        <h3 class="text-center mb-1">Buat Akun Baru</h3>
        <p class="text-center text-muted mb-4">Bergabung menjaga energi sekolah</p>

        <?php if ($pesan == "ada"): ?>
            <div class="alert alert-warning text-center">Username atau NIS sudah terdaftar!</div>
        <?php elseif ($pesan == "kosong"): ?>
            <div class="alert alert-warning text-center">Semua kolom wajib diisi.</div>
        <?php elseif ($pesan == "gagal"): ?>
            <div class="alert alert-danger text-center">Pendaftaran gagal, silakan coba lagi.</div>
        <?php endif; ?>

        <form action="proses_register.php" method="POST">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="level" class="form-label">Daftar Sebagai</label>
                <select class="form-select" id="level" name="level" required onchange="toggleSiswaForm(this.value)">
                    <option value="Siswa">Siswa</option>
                    <option value="Guru">Guru</option>
                </select>
            </div>

            <div id="form-siswa" class="row">
                <div class="col-md-6 mb-3">
                    <label for="nis" class="form-label">NIS</label>
                    <input type="text" inputmode="numeric" pattern="[0-9]+" class="form-control" id="nis" name="nis" placeholder="Nomor Induk Siswa">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kelas" class="form-label">Kelas</label>
                    <input type="text" class="form-control" id="kelas" name="kelas" placeholder="XII RPL 1">
                </div>
            </div>

            <button type="submit" class="btn btn-brand w-100 py-2 mt-2 mb-3">Daftar Sekarang</button>
        </form>

        <div class="text-center">
            <small class="text-muted">Sudah punya akun? <a href="login.php" class="fw-semibold text-decoration-none">Masuk</a></small>
        </div>
    </div>
</div>

<script>
function toggleSiswaForm(level) {
    var form = document.getElementById('form-siswa');
    var isSiswa = (level === 'Siswa');
    form.style.display = isSiswa ? 'flex' : 'none';
    document.getElementById('nis').required = isSiswa;
    document.getElementById('kelas').required = isSiswa;
}
toggleSiswaForm(document.getElementById('level').value);
</script>
</body>
</html>
