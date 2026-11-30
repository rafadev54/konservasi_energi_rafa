<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "Admin" || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: ../login.php");
    exit();
}

// ---------- TAMBAH SISWA BARU ----------
if (($_POST['aksi'] ?? '') === 'tambah') {
    $nis      = trim($_POST['nis'] ?? '');
    $nama     = trim($_POST['nama'] ?? '');
    $kelas    = trim($_POST['kelas'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nis === '' || $nama === '' || $kelas === '' || ($username !== '' && $password === '')) {
        header("location: kelola_siswa.php?tambah=1&pesan=gagal");
        exit();
    }
    if (satu(q($koneksi, "SELECT nis FROM siswa WHERE nis=?", 's', $nis))) {
        header("location: kelola_siswa.php?tambah=1&pesan=nis_ada");
        exit();
    }
    if ($username !== '' && satu(q($koneksi, "SELECT id FROM users WHERE username=?", 's', $username))) {
        header("location: kelola_siswa.php?tambah=1&pesan=user_ada");
        exit();
    }

    $ok = q($koneksi, "INSERT INTO siswa (nis, nama, kelas) VALUES (?, ?, ?)", 'sss', $nis, $nama, $kelas);
    if ($ok && $username !== '') {
        $ok = q($koneksi, "INSERT INTO users (username, password, nama, level) VALUES (?, ?, ?, 'Siswa')",
                'sss', $username, password_hash($password, PASSWORD_DEFAULT), $nama);
        if (!$ok) {
            q($koneksi, "DELETE FROM siswa WHERE nis=?", 's', $nis);   // batalkan agar tidak setengah jadi
        }
    }
    header("location: kelola_siswa.php?pesan=" . ($ok ? 'tambah' : 'gagal'));
    exit();
}

// ---------- EDIT SISWA ----------
$nis_lama = trim($_POST['nis_lama'] ?? '');
$nis      = trim($_POST['nis'] ?? '');
$nama     = trim($_POST['nama'] ?? '');
$kelas    = trim($_POST['kelas'] ?? '');

if ($nis === '' || $nama === '' || $kelas === '') {
    header("location: kelola_siswa.php?pesan=gagal");
    exit();
}

// Ambil nama LAMA dulu (sebelum diubah) supaya akun di tabel users ikut terupdate
$lama = satu(q($koneksi, "SELECT nama FROM siswa WHERE nis=?", 's', $nis_lama));
$nama_lama = $lama['nama'] ?? '';

$ok = q($koneksi, "UPDATE siswa SET nis=?, nama=?, kelas=? WHERE nis=?", 'ssss', $nis, $nama, $kelas, $nis_lama);
if (!$ok) {
    header("location: kelola_siswa.php?pesan=" . ($db_errno == 1062 ? 'nis_ada' : 'gagal'));
    exit();
}

if ($nama_lama !== '' && $nama_lama !== $nama) {
    q($koneksi, "UPDATE users SET nama=? WHERE nama=? AND level='Siswa'", 'ss', $nama, $nama_lama);
}

header("location: kelola_siswa.php?pesan=sukses");
exit();
