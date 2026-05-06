<?php
require '../config/db.php';

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}

$id  = (int)$_GET['id'];
$msg = '';

$aspirasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT a.*, ip.id_pelaporan, ip.lokasi, ip.ket, ip.tanggal, ip.foto, ip.nis, s.nama, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.id_aspirasi = $id
"));

if (isset($_POST['hapus'])) {
    $id_pelaporan = (int)$aspirasi['id_pelaporan'];
    mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi=$id");
    mysqli_query($conn, "DELETE FROM input_aspirasi WHERE id_pelaporan=$id_pelaporan");
    header('Location: aspirasi.php?deleted=1');
    exit;
}

if (isset($_POST['update'])) {
    $status   = mysqli_real_escape_string($conn, $_POST['status']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);
    $foto_feedback = '';
    if (isset($_FILES['foto_feedback']) && $_FILES['foto_feedback']['error'] == UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        $file_type = $_FILES['foto_feedback']['type'];
        $file_size = $_FILES['foto_feedback']['size'];
        
        if (!in_array($file_type, $allowed_types)) {
            $msg = '<div class="alert alert-danger">Tipe file tidak didukung. Gunakan JPG, PNG, atau WEBP.</div>';
        } elseif ($file_size > $max_size) {
            $msg = '<div class="alert alert-danger">Ukuran file terlalu besar. Max 5MB.</div>';
        } else {
            $ext = pathinfo($_FILES['foto_feedback']['name'], PATHINFO_EXTENSION);
            $new_filename = 'feedback_' . $id . '_' . time() . '.' . $ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['foto_feedback']['tmp_name'], $upload_path)) {
                $foto_feedback = $new_filename;
            } else {
                $msg = '<div class="alert alert-danger">Gagal mengupload file.</div>';
            }
        }
    }
    mysqli_query($conn, "UPDATE aspirasi SET status='$status', feedback='$feedback', foto_feedback='$foto_feedback' WHERE id_aspirasi=$id");
    header('Location: histori.php');
    exit;
}

require 'header.php';

if (!$aspirasi) {
    echo '<div class="alert alert-danger">Data tidak ditemukan!</div>';
    require 'footer.php';
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Detail Aspirasi</h4>
    <div class="d-flex gap-2">
        <form method="POST" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?')">
            <button type="submit" name="hapus" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
        </form>
        <a href="aspirasi.php" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<?= $msg ?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-bold">Informasi Aspirasi</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th width="140">Nama Siswa</th><td>: <?= htmlspecialchars($aspirasi['nama']) ?></td></tr>
                    <tr><th>NIS</th><td>: <?= $aspirasi['nis'] ?></td></tr>
                    <tr><th>Kelas</th><td>: <?= htmlspecialchars($aspirasi['kelas']) ?></td></tr>
                    <tr><th>Kategori</th><td>: <?= htmlspecialchars($aspirasi['ket_kategori']) ?></td></tr>
                    <tr><th>Lokasi</th><td>: <?= htmlspecialchars($aspirasi['lokasi']) ?></td></tr>
                    <tr><th>Tanggal</th><td>: <?= date('d/m/Y H:i', strtotime($aspirasi['tanggal'])) ?></td></tr>
                    <tr><th>Keterangan</th><td>: <?= htmlspecialchars($aspirasi['ket']) ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <?php if ($aspirasi['foto']): ?>
        <div class="card mb-3">
            <div class="card-header bg-white fw-bold">Foto Bukti</div>
            <div class="card-body text-center">
                <img src="../uploads/<?= htmlspecialchars($aspirasi['foto']) ?>" class="img-fluid rounded" style="max-height: 250px;">
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-white fw-bold">Update Status & Feedback</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['Proses', 'Selesai', 'Tolak'] as $s): ?>
                            <option value="<?= $s ?>" <?= $aspirasi['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Feedback</label>
                        <textarea name="feedback" class="form-control" rows="4"><?= htmlspecialchars($aspirasi['feedback'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Tanggapan (Opsional)</label>
                        <input type="file" name="foto_feedback" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, WEBP. Max 5MB.</div>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>

        <?php if ($aspirasi['foto_feedback']): ?>
        <div class="card mt-3">
            <div class="card-header bg-white fw-bold">Foto Tanggapan</div>
            <div class="card-body text-center">
                <img src="../uploads/<?= htmlspecialchars($aspirasi['foto_feedback']) ?>" class="img-fluid rounded" style="max-height: 250px;">
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require 'footer.php'; ?>
