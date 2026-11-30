<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || ($_SESSION['level'] != "Siswa" && $_SESSION['level'] != "Guru")) {
    header("location: ../login.php");
    exit();
}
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
    <title>Dashboard - Konservasi Energi rafa</title>
</head>
<body>
    <nav class="navbar navbar-app mb-4">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-lightning-charge-fill me-1"></i> Konservasi Energi</a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3 d-none d-md-inline"><b><?= e($_SESSION['nama']); ?></b> (<?= e($_SESSION['level']); ?>)</span>
                <a href="../logout.php" class="btn btn-nav btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="hero mb-4">
            <h3 class="fw-bold mb-1">Halo, <?= e($_SESSION['nama']); ?>! 👋</h3>
            <p>Mari bersama-sama menjaga dan menghemat penggunaan energi di lingkungan sekolah.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card menu-card">
                    <div class="menu-icon" style="background:#d1fae5;color:#047857;"><i class="bi bi-clipboard-plus"></i></div>
                    <h5>Isi Checklist Energi</h5>
                    <p class="text-muted">Catat kondisi penggunaan perangkat energi hari ini.</p>
                    <a href="tambah_checklist.php" class="btn btn-brand btn-lg">Isi Checklist Baru</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card menu-card">
                    <div class="menu-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="bi bi-clock-history"></i></div>
                    <h5>Riwayat Checklist</h5>
                    <p class="text-muted">Lihat kembali catatan checklist yang pernah dikirimkan.</p>
                    <a href="riwayat_checklist.php" class="btn btn-outline-brand btn-lg">Lihat Riwayat</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
