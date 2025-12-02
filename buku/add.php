<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'dosen', 'mahasiswa']);

require_once '../config/database.php';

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
        $stmt = mysqli_prepare($connection, "INSERT INTO buku(kode_buku, judul_buku, pengarang, penerbit, tahun_terbit, kategori, status_buku) VALUES(?,?,?,?,?,?,?)");
        $tahun_sql = $tahun_terbit ? $tahun_terbit . '-01-01' : null;
        mysqli_stmt_bind_param($stmt, "issssss", $kode_buku, $judul_buku, $pengarang, $penerbit, $tahun_sql, $kategori, $status_buku);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Buku berhasil ditambahkan.";
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($connection);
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
            <h2>Tambah Buku</h2>
            <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
            <?php endif; ?>
            <?php if ($success): ?>
                <?= showAlert($success, 'success') ?>
                <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
            <?php else: ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kode Buku*</label>
                        <input type="number" name="kode_buku" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Buku*</label>
                        <input type="text" name="judul_buku" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pengarang</label>
                        <input type="text" name="pengarang" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" min="1900" max="<?= date('Y') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status_buku" class="form-select">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Hilang">Hilang</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php include '../views/footer.php'; ?>