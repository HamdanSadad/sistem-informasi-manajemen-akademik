<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'dosen', 'mahasiswa']);

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

$stmt = mysqli_prepare($connection, "SELECT * FROM buku WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$book) {
    redirect('index.php');
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_buku = trim($_POST['kode_buku'] ?? '');
    $judul_buku = trim($_POST['judul_buku'] ?? '');
    $pengarang = trim($_POST['pengarang'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $tahun_terbit = trim($_POST['tahun_terbit'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $status_buku = $_POST['status_buku'] ?? 'Tersedia';

    if (empty($kode_buku) || empty($judul_buku)) {
        $error = "Kode dan Judul buku wajib diisi.";
    } else {
        $stmt = mysqli_prepare($connection, "UPDATE buku SET kode_buku=?, judul_buku=?, pengarang=?, penerbit=?, tahun_terbit=?, kategori=?, status_buku=? WHERE id=?");
        $tahun_sql = $tahun_terbit ? $tahun_terbit . '-01-01' : null;
        mysqli_stmt_bind_param($stmt, "issssssi", $kode_buku, $judul_buku, $pengarang, $penerbit, $tahun_sql, $kategori, $status_buku, $id);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Buku berhasil diperbarui.";
            // Refresh data
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($connection, "SELECT * FROM buku WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        } else {
            $error = "Gagal memperbarui: " . mysqli_error($connection);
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
            <h2>Edit Buku</h2>
            <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
            <?php endif; ?>
            <?php if ($success): ?>
                <?= showAlert($success, 'success') ?>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Kode Buku*</label>
                    <input type="number" name="kode_buku" class="form-control" value="<?= htmlspecialchars($book['kode_buku']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Judul Buku*</label>
                    <input type="text" name="judul_buku" class="form-control" value="<?= htmlspecialchars($book['judul_buku']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" value="<?= htmlspecialchars($book['pengarang']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($book['penerbit']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control"
                           value="<?= $book['tahun_terbit'] ? date('Y', strtotime($book['tahun_terbit'])) : '' ?>"
                           min="1900" max="<?= date('Y') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($book['kategori']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status_buku" class="form-select">
                        <option value="Tersedia" <?= $book['status_buku'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Dipinjam" <?= $book['status_buku'] === 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                        <option value="Hilang" <?= $book['status_buku'] === 'Hilang' ? 'selected' : '' ?>>Hilang</option>
                        <option value="Rusak" <?= $book['status_buku'] === 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </main>
    </div>
</div>
<?php include '../views/footer.php'; ?>