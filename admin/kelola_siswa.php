<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "Admin") {
    header("location: ../login.php");
    exit();
}

$pesan = $_GET['pesan'] ?? '';
$mode_tambah = isset($_GET['tambah']);
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = satu(q($koneksi, "SELECT * FROM siswa WHERE nis=?", 's', $_GET['edit']));
}
$siswa = q($koneksi, "SELECT * FROM siswa ORDER BY nis ASC");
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
    <title>Kelola Data Siswa - Konservasi Energi rafa</title>
</head>
<body>
    <nav class="navbar navbar-app admin mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php"><i class="bi bi-arrow-left"></i> Dashboard Admin</a>
            <span class="navbar-text d-none d-md-inline">Kelola Data Siswa</span>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if ($pesan == 'sukses'): ?><div class="alert alert-success">Data siswa berhasil diperbarui.</div>
        <?php elseif ($pesan == 'hapus'): ?><div class="alert alert-success">Data siswa berhasil dihapus.</div>
        <?php elseif ($pesan == 'tambah'): ?><div class="alert alert-success">Siswa baru berhasil ditambahkan.</div>
        <?php elseif ($pesan == 'user_ada'): ?><div class="alert alert-warning">Username tersebut sudah dipakai. Gunakan username lain.</div>
        <?php elseif ($pesan == 'nis_ada'): ?><div class="alert alert-warning">NIS tersebut sudah dipakai siswa lain.</div>
        <?php elseif ($pesan == 'gagal'): ?><div class="alert alert-danger">Terjadi kesalahan saat menyimpan data.</div>
        <?php endif; ?>

        <div class="row">
            <?php if ($mode_tambah && !$edit_data): ?>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header brand"><i class="bi bi-person-plus"></i> Tambah Siswa Baru</div>
                    <div class="card-body">
                        <form action="proses_siswa.php" method="POST">
                            <input type="hidden" name="aksi" value="tambah">
                            <div class="mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" inputmode="numeric" pattern="[0-9]+" class="form-control" name="nis" placeholder="Nomor Induk Siswa" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <input type="text" class="form-control" name="kelas" placeholder="Contoh: XII RPL 1" required>
                            </div>
                            <hr>
                            <p class="small text-muted mb-2"><i class="bi bi-key"></i> Akun login (opsional). Kosongkan jika siswa belum perlu akun.</p>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-brand w-100">Simpan Siswa</button>
                            <a href="kelola_siswa.php" class="btn btn-light w-100 mt-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($edit_data): ?>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header warn"><i class="bi bi-pencil-square"></i> Edit Data Siswa</div>
                    <div class="card-body">
                        <form action="proses_siswa.php" method="POST">
                            <input type="hidden" name="nis_lama" value="<?= e($edit_data['nis']); ?>">
                            <div class="mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" inputmode="numeric" pattern="[0-9]+" class="form-control" name="nis" value="<?= e($edit_data['nis']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" value="<?= e($edit_data['nama']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <input type="text" class="form-control" name="kelas" value="<?= e($edit_data['kelas']); ?>" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-semibold">Simpan Perubahan</button>
                            <a href="kelola_siswa.php" class="btn btn-light w-100 mt-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="<?= ($edit_data || $mode_tambah) ? 'col-lg-8' : 'col-12'; ?>">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-1">
                        <span>Daftar Siswa Terdaftar</span>
                        <a href="kelola_siswa.php?tambah=1" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah Siswa</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                            <?php $no = 1; if ($siswa instanceof mysqli_result && mysqli_num_rows($siswa) > 0): while ($row = mysqli_fetch_assoc($siswa)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><b><?= e($row['nis']); ?></b></td>
                                    <td><?= e($row['nama']); ?></td>
                                    <td><span class="badge badge-soft-blue"><?= e($row['kelas']); ?></span></td>
                                    <td class="text-center">
                                        <a href="kelola_siswa.php?edit=<?= urlencode($row['nis']); ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                                        <a href="hapus_siswa.php?nis=<?= urlencode($row['nis']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus siswa ini? Akun dan checklist siswa terkait juga akan terhapus.')"><i class="bi bi-trash"></i> Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                                <tr><td colspan="5" class="text-center text-muted p-4">Belum ada data siswa terdaftar.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
