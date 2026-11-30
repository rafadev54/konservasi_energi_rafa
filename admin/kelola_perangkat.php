<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] != "Admin") {
    header("location: ../login.php");
    exit();
}

$pesan = $_GET['pesan'] ?? '';
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = satu(q($koneksi, "SELECT * FROM perangkat WHERE id_perangkat=?", 'i', (int)$_GET['edit']));
}
$perangkat = q($koneksi, "SELECT * FROM perangkat ORDER BY id_perangkat DESC");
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
    <title>Kelola Perangkat - Konservasi Energi rafa</title>
</head>
<body>
    <nav class="navbar navbar-app admin mb-4">
        <div class="container">
            <a class="navbar-brand" href="dashboard_admin.php"><i class="bi bi-arrow-left"></i> Dashboard Admin</a>
            <span class="navbar-text d-none d-md-inline">Kelola Perangkat Konservasi</span>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if ($pesan == 'sukses'): ?><div class="alert alert-success">Data perangkat berhasil disimpan.</div>
        <?php elseif ($pesan == 'hapus'): ?><div class="alert alert-success">Perangkat berhasil dihapus.</div>
        <?php elseif ($pesan == 'gagal'): ?><div class="alert alert-danger">Gagal menyimpan perangkat. Periksa kembali isian Anda.</div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header blue"><i class="bi bi-plus-circle"></i> <?= $edit_data ? 'Edit Perangkat' : 'Tambah Perangkat Baru'; ?></div>
                    <div class="card-body">
                        <form action="proses_perangkat.php" method="POST">
                            <input type="hidden" name="id_perangkat" value="<?= e($edit_data['id_perangkat'] ?? ''); ?>">
                            <input type="hidden" name="aksi" value="<?= $edit_data ? 'edit' : 'tambah'; ?>">
                            <div class="mb-3">
                                <label for="nama_perangkat" class="form-label">Nama Perangkat</label>
                                <input type="text" class="form-control" id="nama_perangkat" name="nama_perangkat" value="<?= e($edit_data['nama_perangkat'] ?? ''); ?>" placeholder="Contoh: AC Ruang Guru" required>
                            </div>
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Perangkat</label>
                                <input type="text" class="form-control" id="jenis" name="jenis" value="<?= e($edit_data['jenis'] ?? ''); ?>" placeholder="Contoh: Elektronik / Pendingin" required>
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Catatan / lokasi spesifik perangkat..."><?= e($edit_data['keterangan'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><?= $edit_data ? 'Simpan Perubahan' : 'Tambah Perangkat'; ?></button>
                            <?php if ($edit_data): ?><a href="kelola_perangkat.php" class="btn btn-light w-100 mt-2">Batal Edit</a><?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">Daftar Perangkat Energi</div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead><tr><th>No</th><th>Nama Perangkat</th><th>Jenis</th><th>Keterangan</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                            <?php $no = 1; if ($perangkat instanceof mysqli_result && mysqli_num_rows($perangkat) > 0): while ($row = mysqli_fetch_assoc($perangkat)): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><b><?= e($row['nama_perangkat']); ?></b></td>
                                    <td><span class="badge badge-soft"><?= e($row['jenis']); ?></span></td>
                                    <td><?= $row['keterangan'] ? e($row['keterangan']) : '-'; ?></td>
                                    <td class="text-center">
                                        <a href="kelola_perangkat.php?edit=<?= (int)$row['id_perangkat']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <a href="hapus_perangkat.php?id=<?= (int)$row['id_perangkat']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus perangkat ini? Data checklist yang memakai perangkat ini juga ikut terhapus.')"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                                <tr><td colspan="5" class="text-center text-muted p-4">Belum ada data perangkat.</td></tr>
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
