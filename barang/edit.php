<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'kaprodi']); // hanya admin & kaprodi

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

$stmt = mysqli_prepare($connection, "SELECT * FROM barang WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$barang) {
    redirect('index.php');
}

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
        // ✅ Simpan ke variabel dulu (wajib untuk bind_param)
        $harga_float = (float) $harga;

        $stmt = mysqli_prepare($connection, "UPDATE barang SET kodebrg = ?, nama_barang = ?, harga = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssdi", $kodebrg, $nama_barang, $harga_float, $id);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Barang berhasil diperbarui.";
            // Refresh data
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($connection, "SELECT * FROM barang WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        } else {
            if (mysqli_errno($connection) == 1062) {
                $error = "Kode barang sudah digunakan.";
            } else {
                $error = "Gagal memperbarui: " . mysqli_error($connection);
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
            <h2>Edit Barang</h2>
            <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
            <?php endif; ?>
            <?php if ($success): ?>
                <?= showAlert($success, 'success') ?>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Kode Barang*</label>
                    <input type="text" name="kodebrg" class="form-control" value="<?= htmlspecialchars($barang['kodebrg']) ?>" maxlength="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Barang*</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($barang['nama_barang']) ?>" maxlength="50" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga*</label>
                    <input type="number" name="harga" class="form-control" value="<?= $barang['harga'] ?>" min="1" step="any" required>
                </div>
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </main>
    </div>
</div>
<?php include '../views/footer.php'; ?>