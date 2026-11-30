<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level'])) {
    header("location: ../login.php");
    exit();
}

$level     = $_SESSION['level'];
$nama_user = $_SESSION['nama'];
$pesan     = $_GET['pesan'] ?? '';

// Siswa hanya melihat laporannya sendiri; Guru & Admin melihat semua
$nis_filter = null;
if ($level == 'Siswa') {
    $me = satu(q($koneksi, "SELECT nis FROM siswa WHERE nama=? LIMIT 1", 's', $nama_user));
    $nis_filter = $me['nis'] ?? '';
}

$sql = "SELECT c.tanggal, c.jam, s.nama AS nama_siswa, s.nis,
               p.nama_perangkat, d.tahapan, d.kondisi, d.status, d.keterangan
        FROM checklist c
        JOIN detail_checklist d ON c.id_checklist = d.id_checklist
        JOIN siswa s ON c.nis = s.nis
        JOIN perangkat p ON d.id_perangkat = p.id_perangkat "
      . ($nis_filter !== null ? "WHERE c.nis = ? " : "")
      . "ORDER BY c.id_checklist DESC, d.id_detail DESC";
$query = ($nis_filter !== null) ? q($koneksi, $sql, 's', $nis_filter) : q($koneksi, $sql);

// Link relatif ini berfungsi baik dibuka dari folder admin maupun user
$home   = ($level == 'Admin') ? '../admin/dashboard_admin.php' : '../user/dashboard_user.php';
$tambah = '../user/tambah_checklist.php';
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
    <title>Riwayat Checklist - Konservasi Energi rafa</title>
</head>
<body>
    <nav class="navbar navbar-app <?= $level == 'Admin' ? 'admin' : ''; ?> mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= $home; ?>"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
            <span class="navbar-text d-none d-md-inline">Riwayat Laporan Konservasi Energi</span>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if ($pesan == 'sukses'): ?><div class="alert alert-success"><i class="bi bi-check-circle"></i> Laporan checklist berhasil disimpan.</div><?php endif; ?>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span class="fs-6">Daftar Laporan Checklist</span>
                <a href="<?= $tambah; ?>" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah Laporan Baru</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr><th>No</th><th>Waktu</th><th>Siswa / NIS</th><th>Perangkat</th><th>Tahapan</th><th>Kondisi</th><th>Status Hemat</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    if (!$query) {
                        echo '<tr><td colspan="8" class="text-center text-danger p-4">Gagal membaca data: ' . e($db_error) . '</td></tr>';
                    } elseif (mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $badge = ($row['status'] == 'Ya') ? 'badge-ya' : 'badge-tidak';
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><small class="text-muted"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></small><br><b><?= date('H:i', strtotime($row['jam'])); ?> WIB</b></td>
                            <td><b><?= e($row['nama_siswa']); ?></b><br><small class="text-muted">NIS: <?= e($row['nis']); ?></small></td>
                            <td><b><?= e($row['nama_perangkat']); ?></b></td>
                            <td><span class="badge badge-soft-gray"><?= e($row['tahapan']); ?></span></td>
                            <td><?= e($row['kondisi']); ?></td>
                            <td><span class="badge <?= $badge; ?>"><?= e($row['status']); ?></span></td>
                            <td><?= $row['keterangan'] ? e($row['keterangan']) : '-'; ?></td>
                        </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-muted p-4">Belum ada laporan checklist yang diisi.</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
