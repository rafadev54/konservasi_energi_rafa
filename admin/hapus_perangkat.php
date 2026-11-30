<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "Admin") {
    header("location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    q($koneksi, "DELETE FROM perangkat WHERE id_perangkat=?", 'i', (int)$_GET['id']);
}

header("location: kelola_perangkat.php?pesan=hapus");
exit();
