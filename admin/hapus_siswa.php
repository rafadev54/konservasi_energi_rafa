<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "Admin") {
    header("location: ../login.php");
    exit();
}

if (isset($_GET['nis'])) {
    $nis  = $_GET['nis'];
    $data = satu(q($koneksi, "SELECT nama FROM siswa WHERE nis=?", 's', $nis));
    $nama = $data['nama'] ?? '';

    q($koneksi, "DELETE FROM siswa WHERE nis=?", 's', $nis);   // checklist ikut terhapus (ON DELETE CASCADE)
    if ($nama !== '') {
        q($koneksi, "DELETE FROM users WHERE nama=? AND level='Siswa'", 's', $nama);
    }
}

header("location: kelola_siswa.php?pesan=hapus");
exit();
