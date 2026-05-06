<?php
require '../config/db.php';

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

$nis = $_SESSION['nis'];
$msg = '';

if (isset($_POST['submit'])) {
    $id_kategori = (int)$_POST['id_kategori'];
    $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $ket         = mysqli_real_escape_string($conn, $_POST['ket']);
    $foto        = '';

    if (!empty($_FILES['foto']['name'])) {
        $ext     = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            $msg = 'error:Format foto tidak didukung! Gunakan JPG, PNG, atau GIF.';
        } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $msg = 'error:Ukuran foto maksimal 2MB!';
        } else {
            $foto = time() . '_' . $nis . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $foto);
        }
    }

    if (!$msg) {
        mysqli_query($conn, "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, foto) VALUES ($nis, $id_kategori, '$lokasi', '$ket', '$foto')");
        $id_pelaporan = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO aspirasi (id_pelaporan, id_kategori) VALUES ($id_pelaporan, $id_kategori)");
        $_SESSION['submit_success'] = 'Laporan berhasil dikirim! Kami akan segera menindaklanjuti.';
        header("Location: histori.php?success=1");
        exit;
    }
}

require 'header.php';

$kategori_list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori");
?>

<div class="page-title">Buat Laporan</div>
<div class="page-sub">Ceritakan masalah yang kamu temui di sekolah</div>

<?php if ($msg): ?>
<?php [$type, $text] = explode(':', $msg, 2); ?>
<div class="card mb-3" style="padding:14px 16px;border-left:3px solid <?= $type=='success'?'#2e7d32':'#e03131' ?>;display:flex;align-items:center;gap:10px;flex-direction:row">
    <i class="bi bi-<?= $type=='success'?'check-circle-fill':'exclamation-circle-fill' ?>" style="color:<?= $type=='success'?'#2e7d32':'#e03131' ?>;font-size:1.1rem;flex-shrink:0"></i>
    <span style="font-size:0.85rem;color:#333"><?= htmlspecialchars($text) ?></span>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label" style="font-size:0.82rem;font-weight:600;color:#555">Kategori Masalah</label>
                <select name="id_kategori" class="form-select form-select-sm" required>
                    <option value="">-- Pilih kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                    <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['ket_kategori']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-size:0.82rem;font-weight:600;color:#555">Lokasi Kejadian</label>
                <input type="text" name="lokasi" class="form-control form-control-sm" placeholder="Contoh: Kelas X-A, Kantin..." required>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-size:0.82rem;font-weight:600;color:#555">Keterangan</label>
                <textarea name="ket" class="form-control form-control-sm" rows="4" placeholder="Jelaskan dengan detail..." required></textarea>
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-size:0.82rem;font-weight:600;color:#555">
                    Foto Bukti <span style="color:#adb5bd;font-weight:400">(opsional, maks 2MB)</span>
                </label>
                <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
            </div>
            <button type="submit" name="submit" class="btn btn-primary" style="padding:9px 24px">
                <i class="bi bi-send me-2"></i>Kirim Laporan
            </button>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>
