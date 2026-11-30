<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: ../login.php");
    exit();
}

$level = $_SESSION['level'];

// NIS: untuk Siswa diambil dari akunnya (tidak bisa dipalsukan lewat form)
if ($level == 'Siswa') {
    $me  = satu(q($koneksi, "SELECT nis FROM siswa WHERE nama=? LIMIT 1", 's', $_SESSION['nama']));
    $nis = $me['nis'] ?? '';
} else {
    $nis = trim($_POST['nis'] ?? '');
}

$tanggal      = $_POST['tanggal'] ?? '';
$jam          = $_POST['jam'] ?? '';
$id_perangkat = (int)($_POST['id_perangkat'] ?? 0);
$tahapan      = $_POST['tahapan'] ?? '';
$status       = $_POST['status'] ?? '';
$kondisi      = trim($_POST['kondisi'] ?? '');
$keterangan   = trim($_POST['keterangan'] ?? '');

$valid = $nis !== '' && $tanggal !== '' && $jam !== '' && $id_perangkat > 0 && $kondisi !== ''
      && in_array($tahapan, ['SEBELUM', 'SELAMA', 'SESUDAH', '5R'], true)
      && in_array($status, ['Ya', 'Tidak'], true);

$ok = false;
if ($valid) {
    mysqli_begin_transaction($koneksi);
    $ok = q($koneksi, "INSERT INTO checklist (nis, tanggal, jam) VALUES (?, ?, ?)", 'sss', $nis, $tanggal, $jam);
    if ($ok) {
        $id_checklist = mysqli_insert_id($koneksi);
        $ok = q($koneksi,
            "INSERT INTO detail_checklist (id_checklist, id_perangkat, tahapan, kondisi, status, keterangan) VALUES (?, ?, ?, ?, ?, ?)",
            'iissss', $id_checklist, $id_perangkat, $tahapan, $kondisi, $status, $keterangan);
    }
    $ok ? mysqli_commit($koneksi) : mysqli_rollback($koneksi);
}

if ($ok) {
    header("location: " . ($level == 'Admin' ? '../admin/data_checklist.php' : 'riwayat_checklist.php') . "?pesan=sukses");
} else {
    header("location: tambah_checklist.php?pesan=gagal");
}
exit();
