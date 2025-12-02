<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireRoleAccess(['admin', 'dekan']); // Hanya admin & dekan

require_once '../config/database.php';

$result = mysqli_query($connection, "SELECT * FROM matakuliah ORDER BY id DESC");
?>

<?php include '../views/header.php'; ?>
<?php include '../views/topnav.php'; ?>
<div class="container-fluid">
    <div class="row">
        <?php include '../views/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Daftar Mata Kuliah</h2>
                <a href="add.php" class="btn btn-primary">+ Tambah Mata Kuliah</a>
            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Kode MK</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= (int)$row['id'] ?></td>
                                    <td><?= (int)$row['kodemk'] ?></td>
                                    <td><?= htmlspecialchars($row['namamk']) ?></td>
                                    <td><?= (int)$row['sks'] ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus mata kuliah ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Belum ada data mata kuliah.</div>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php include '../views/footer.php'; ?>