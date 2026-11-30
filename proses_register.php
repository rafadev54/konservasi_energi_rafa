<?php
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: register.php");
    exit();
}

$nama     = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
// Hanya Siswa / Guru yang boleh mendaftar sendiri (Admin tidak bisa dipilih lewat form)
$level    = (($_POST['level'] ?? '') === 'Guru') ? 'Guru' : 'Siswa';
$nis      = trim($_POST['nis'] ?? '');
$kelas    = trim($_POST['kelas'] ?? '');

if ($nama === '' || $username === '' || $password === '' || ($level === 'Siswa' && ($nis === '' || $kelas === ''))) {
    header("location: register.php?pesan=kosong");
    exit();
}

// Username sudah dipakai?
if (satu(q($koneksi, "SELECT id FROM users WHERE username=?", 's', $username))) {
    header("location: register.php?pesan=ada");
    exit();
}
// NIS sudah dipakai?
if ($level === 'Siswa' && satu(q($koneksi, "SELECT nis FROM siswa WHERE nis=?", 's', $nis))) {
    header("location: register.php?pesan=ada");
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$ok = q($koneksi, "INSERT INTO users (username, password, nama, level) VALUES (?, ?, ?, ?)", 'ssss', $username, $hash, $nama, $level);

if ($ok && $level === 'Siswa') {
    $ok = q($koneksi, "INSERT INTO siswa (nis, nama, kelas) VALUES (?, ?, ?)", 'sss', $nis, $nama, $kelas);
    if (!$ok) {
        // Batalkan akun agar tidak ada data setengah jadi
        q($koneksi, "DELETE FROM users WHERE username=?", 's', $username);
    }
}

header("location: " . ($ok ? "login.php?pesan=registrasi_berhasil" : "register.php?pesan=gagal"));
exit();
