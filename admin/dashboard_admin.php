<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "Admin") {
    header("location: ../login.php");
    exit();
}

function hitung($k, $tabel) {
    $r = mysqli_query($k, "SELECT COUNT(*) AS c FROM $tabel");
    return $r ? mysqli_fetch_assoc($r)['c'] : 0;
}
$total_siswa     = hitung($koneksi, 'siswa');
$total_perangkat = hitung($koneksi, 'perangkat');
$total_checklist = hitung($koneksi, 'checklist');
$total_users     = hitung($koneksi, 'users');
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
    <title>Dashboard Admin - Konservasi Energi rafa</title>
</head>
<body>
    <nav class="navbar navbar-app admin mb-4">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-lightning-charge-fill me-1"></i> Konservasi Energi <small class="opacity-75 fw-normal">| Admin</small></a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 d-none d-md-inline">Halo, <b><?= e($_SESSION['nama']); ?></b></span>
                <a href="../logout.php" class="btn btn-nav btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3"><div class="card stat-card g-blue"><small>Total Siswa</small><h2><?= $total_siswa; ?></h2><i class="bi bi-people-fill stat-icon"></i></div></div>
            <div class="col-6 col-lg-3"><div class="card stat-card g-green"><small>Total Perangkat</small><h2><?= $total_perangkat; ?></h2><i class="bi bi-plug-fill stat-icon"></i></div></div>
            <div class="col-6 col-lg-3"><div class="card stat-card g-amber"><small>Total Checklist</small><h2><?= $total_checklist; ?></h2><i class="bi bi-clipboard-check-fill stat-icon"></i></div></div>
            <div class="col-6 col-lg-3"><div class="card stat-card g-violet"><small>Total Pengguna</small><h2><?= $total_users; ?></h2><i class="bi bi-person-badge-fill stat-icon"></i></div></div>
        </div>

        <h4 class="section-title">Menu Kelola Sistem</h4>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card menu-card">
                    <div class="menu-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="bi bi-people"></i></div>
                    <h5>Data Siswa</h5>
                    <p class="text-muted">Kelola data seluruh siswa terdaftar.</p>
                    <a href="kelola_siswa.php" class="btn btn-primary">Kelola Siswa</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card menu-card">
                    <div class="menu-icon" style="background:#d1fae5;color:#047857;"><i class="bi bi-plug"></i></div>
                    <h5>Perangkat Konservasi</h5>
                    <p class="text-muted">Kelola daftar alat &amp; perangkat energi.</p>
                    <a href="kelola_perangkat.php" class="btn btn-brand">Kelola Perangkat</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card menu-card">
                    <div class="menu-icon" style="background:#fef3c7;color:#b45309;"><i class="bi bi-clipboard-data"></i></div>
                    <h5>Laporan Checklist</h5>
                    <p class="text-muted">Lihat semua riwayat checklist energi.</p>
                    <a href="data_checklist.php" class="btn btn-warning">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
