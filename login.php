<?php
session_start();
if (isset($_SESSION['level'])) {
    header("location: " . ($_SESSION['level'] == 'Admin' ? 'admin/dashboard_admin.php' : 'user/dashboard_user.php'));
    exit();
}
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Konservasi Energi rafa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="auth-logo"><i class="bi bi-lightning-charge-fill"></i></div>
        <h3 class="text-center mb-1">Konservasi Energi</h3>
        <p class="text-center text-muted mb-4">Masuk untuk melanjutkan</p>

        <?php if ($pesan == "gagal"): ?>
            <div class="alert alert-danger text-center">Username atau password salah!</div>
        <?php elseif ($pesan == "registrasi_berhasil"): ?>
            <div class="alert alert-success text-center">Akun berhasil dibuat! Silakan login.</div>
        <?php endif; ?>

        <form action="cek_login.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-icon">
                    <i class="bi bi-person"></i>
                    <input type="text" class="form-control" id="username" name="username" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-brand w-100 py-2 mb-3">Masuk</button>
        </form>

        <div class="text-center">
            <small class="text-muted">Belum punya akun? <a href="register.php" class="fw-semibold text-decoration-none">Daftar di sini</a></small>
        </div>
    </div>
</div>
</body>
</html>
