<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "Admin" || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: ../login.php");
    exit();
}

$aksi           = $_POST['aksi'] ?? '';
$nama_perangkat = trim($_POST['nama_perangkat'] ?? '');
$jenis          = trim($_POST['jenis'] ?? '');
$keterangan     = trim($_POST['keterangan'] ?? '');

if ($nama_perangkat === '' || $jenis === '') {
    header("location: kelola_perangkat.php?pesan=gagal");
    exit();
}

if ($aksi == "tambah") {
    $ok = q($koneksi, "INSERT INTO perangkat (nama_perangkat, jenis, keterangan) VALUES (?, ?, ?)", 'sss', $nama_perangkat, $jenis, $keterangan);
} elseif ($aksi == "edit") {
    $ok = q($koneksi, "UPDATE perangkat SET nama_perangkat=?, jenis=?, keterangan=? WHERE id_perangkat=?", 'sssi', $nama_perangkat, $jenis, $keterangan, (int)($_POST['id_perangkat'] ?? 0));
} else {
    $ok = false;
}

header("location: kelola_perangkat.php?pesan=" . ($ok ? 'sukses' : 'gagal'));
exit();
