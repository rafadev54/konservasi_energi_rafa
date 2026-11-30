<?php
mysqli_report(MYSQLI_REPORT_OFF);
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "konservasi_energi_rafa";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

// Escape output HTML (mencegah XSS)
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Query aman (prepared statement).
// SELECT  -> mysqli_result | false
// lainnya -> true | false  (kode error ada di $db_errno)
function q($k, $sql, $types = '', ...$params) {
    global $db_errno, $db_error;
    $db_errno = 0; $db_error = '';
    $st = mysqli_prepare($k, $sql);
    if (!$st) { $db_errno = mysqli_errno($k); $db_error = mysqli_error($k); return false; }
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    if (!mysqli_stmt_execute($st)) {
        $db_errno = mysqli_stmt_errno($st); $db_error = mysqli_stmt_error($st);
        return false;
    }
    $res = mysqli_stmt_get_result($st);
    return $res === false ? true : $res;
}

// Ambil satu baris dari hasil q()
function satu($res) {
    return ($res instanceof mysqli_result) ? mysqli_fetch_assoc($res) : null;
}
