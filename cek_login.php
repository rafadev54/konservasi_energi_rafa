<?php
session_start();
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: login.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$data = satu(q($koneksi, "SELECT * FROM users WHERE username=?", 's', $username));

$valid = false;
if ($data) {
    if (password_verify($password, $data['password'])) {
        $valid = true;
    } elseif (hash_equals($data['password'], $password)) {
        // Akun lama (password belum di-hash): login berhasil, lalu otomatis diamankan
        $valid = true;
        q($koneksi, "UPDATE users SET password=? WHERE id=?", 'si', password_hash($password, PASSWORD_DEFAULT), $data['id']);
    }
}

if ($valid) {
    session_regenerate_id(true);
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama']     = $data['nama'];
    $_SESSION['level']    = $data['level'];

    if ($data['level'] == "Admin") {
        header("location: admin/dashboard_admin.php");
    } else {
        header("location: user/dashboard_user.php");
    }
    exit();
}

header("location: login.php?pesan=gagal");
exit();
