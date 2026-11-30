<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level'])) {
    header("location: ../login.php");
    exit();
}

$level = $_SESSION['level'];
$home  = ($level == 'Admin') ? '../admin/dashboard_admin.php' : 'dashboard_user.php';
$pesan = $_GET['pesan'] ?? '';

// Siswa: NIS otomatis dari akunnya. Guru/Admin: pilih siswa dari daftar.
$me = null; $daftar_siswa = null;
if ($level == 'Siswa') {
    $me = satu(q($koneksi, "SELECT nis, nama, kelas FROM siswa WHERE nama=? LIMIT 1", 's', $_SESSION['nama']));
} else {
    $daftar_siswa = q($koneksi, "SELECT nis, nama, kelas FROM siswa ORDER BY nama ASC");
}
$perangkat = q($koneksi, "SELECT id_perangkat, nama_perangkat, jenis FROM perangkat ORDER BY nama_perangkat ASC");
$ada_perangkat = ($perangkat instanceof mysqli_result) && mysqli_num_rows($perangkat) > 0;
$bisa_kirim = $ada_perangkat && ($level != 'Siswa' || $me);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <title>Isi Checklist - Konservasi Energi rafa</title>
</head>
<body>
    <nav class="navbar navbar-app <?= $level == 'Admin' ? 'admin' : ''; ?> mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= $home; ?>"><i class="bi bi-arrow-left"></i> Dashboard</a>
            <span class="navbar-text d-none d-md-inline">Form Checklist Konservasi Energi</span>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="card col-lg-8 mx-auto">
            <div class="card-header brand"><i class="bi bi-clipboard-plus"></i> Input Laporan Checklist Energi</div>
            <div class="card-body p-4">
                <?php if ($pesan == 'gagal'): ?><div class="alert alert-danger">Laporan gagal disimpan. Pastikan semua kolom terisi dengan benar.</div><?php endif; ?>
                <?php if (!$ada_perangkat): ?><div class="alert alert-warning">Belum ada perangkat. Minta Admin menambahkan perangkat terlebih dahulu.</div><?php endif; ?>
                <?php if ($level == 'Siswa' && !$me): ?><div class="alert alert-warning">Data siswa untuk akun ini tidak ditemukan. Hubungi Admin.</div><?php endif; ?>

                <form action="proses_checklist.php" method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="tanggal" class="form-label">Tanggal Pengamatan</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jam" class="form-label">Jam Pengamatan</label>
                            <input type="time" class="form-control" id="jam" name="jam" value="<?= date('H:i'); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Siswa</label>
                        <?php if ($level == 'Siswa'): ?>
                            <input type="text" class="form-control" value="<?= $me ? e($me['nama'] . ' (NIS ' . $me['nis'] . ' - ' . $me['kelas'] . ')') : '-'; ?>" disabled>
                        <?php else: ?>
                            <select class="form-select" name="nis" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php if ($daftar_siswa instanceof mysqli_result): while ($s = mysqli_fetch_assoc($daftar_siswa)): ?>
                                    <option value="<?= e($s['nis']); ?>"><?= e($s['nama']); ?> - NIS <?= e($s['nis']); ?> (<?= e($s['kelas']); ?>)</option>
                                <?php endwhile; endif; ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-plug text-success"></i> Detail Pengamatan Perangkat</h6>

                    <div class="mb-3">
                        <label for="id_perangkat" class="form-label">Pilih Perangkat Energi</label>
                        <select class="form-select" id="id_perangkat" name="id_perangkat" required>
                            <option value="">-- Pilih Perangkat --</option>
                            <?php if ($ada_perangkat): while ($p = mysqli_fetch_assoc($perangkat)): ?>
                                <option value="<?= (int)$p['id_perangkat']; ?>"><?= e($p['nama_perangkat']); ?> (<?= e($p['jenis']); ?>)</option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="tahapan" class="form-label">Tahapan Kegiatan</label>
                            <select class="form-select" id="tahapan" name="tahapan" required>
                                <option value="SEBELUM">SEBELUM</option>
                                <option value="SELAMA">SELAMA</option>
                                <option value="SESUDAH">SESUDAH</option>
                                <option value="5R">5R</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status Hemat Energi?</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Ya">Ya (Sesuai Aturan)</option>
                                <option value="Tidak">Tidak (Pemborosan / Penyimpangan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi Perangkat</label>
                        <input type="text" class="form-control" id="kondisi" name="kondisi" placeholder="Contoh: Menyala tanpa pengguna / AC dingin normal" required>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label">Keterangan / Catatan Tambahan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Tuliskan alasan atau tindakan penanganan jika ada..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 py-2" <?= $bisa_kirim ? '' : 'disabled'; ?>><i class="bi bi-send"></i> Kirim Laporan Checklist</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
