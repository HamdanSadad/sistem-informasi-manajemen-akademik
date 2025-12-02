<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'kaprodi']);

require_once '../config/database.php';

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodebrg = trim($_POST['kodebrg'] ?? '');
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $harga = trim($_POST['harga'] ?? '');

    if (empty($kodebrg) || empty($nama_barang) || empty($harga)) {
        $error = "Semua field wajib diisi.";
    } elseif (!is_numeric($harga) || $harga <= 0) {
        $error = "Harga harus berupa angka positif.";
    } else {
        // Siapkan nilai langsung sebagai variabel (bukan ekspresi)
        $harga_float = (float) $harga;

        $stmt = mysqli_prepare($connection, "INSERT INTO barang(kodebrg, nama_barang, harga) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssd", $kodebrg, $nama_barang, $harga_float);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Barang berhasil ditambahkan.";
        } else {
            if (mysqli_errno($connection) == 1062) {
                $error = "Kode barang sudah digunakan.";
            } else {
                $error = "Gagal menyimpan: " . mysqli_error($connection);
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../views/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <h2>Tambah Barang</h2>
            <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
            <?php endif; ?>
            <?php if ($success): ?>
                <?= showAlert($success, 'success') ?>
                <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
            <?php else: ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kode Barang*</label>
                        <input type="text" name="kodebrg" class="form-control" maxlength="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Barang*</label>
                        <input type="text" name="nama_barang" class="form-control" maxlength="50" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga*</label>
                        <input type="number" name="harga" class="form-control" min="1" step="any" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php include '../views/footer.php'; ?>