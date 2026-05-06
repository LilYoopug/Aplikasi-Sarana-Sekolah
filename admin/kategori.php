<?php
require 'header.php';
require '../config/db.php';

$msg = '';

if (isset($_POST['tambah'])) {
    $ket = mysqli_real_escape_string($conn, $_POST['ket_kategori']);
    mysqli_query($conn, "INSERT INTO kategori (ket_kategori) VALUES ('$ket')");
    $msg = '<div class="alert alert-success">Kategori berhasil ditambahkan!</div>';
}

if (isset($_POST['edit'])) {
    $id  = (int)$_POST['id_kategori'];
    $ket = mysqli_real_escape_string($conn, $_POST['ket_kategori']);
    mysqli_query($conn, "UPDATE kategori SET ket_kategori='$ket' WHERE id_kategori=$id");
    $msg = '<div class="alert alert-success">Kategori berhasil diupdate!</div>';
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id");
    $msg = '<div class="alert alert-success">Kategori berhasil dihapus!</div>';
}

$list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Kelola Kategori</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </button>
</div>

<?= $msg ?>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($list)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit"
                            data-id="<?= $row['id_kategori'] ?>"
                            data-ket="<?= htmlspecialchars($row['ket_kategori']) ?>">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="?hapus=<?= $row['id_kategori'] ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Hapus kategori ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="ket_kategori" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_kategori" id="editId">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="ket_kategori" id="editKet" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="edit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('modalEdit').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('editId').value  = btn.dataset.id;
    document.getElementById('editKet').value = btn.dataset.ket;
});
</script>

<?php require 'footer.php'; ?>
