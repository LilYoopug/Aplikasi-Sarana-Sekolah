<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: ../index.php"); exit;
}
require '../../config/db.php';

$nis = $_SESSION['nis'];
$msg = '';

if (isset($_POST['submit'])) {
    $id_kategori = (int)$_POST['id_kategori'];
    $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $ket         = mysqli_real_escape_string($conn, $_POST['ket']);
    $foto        = '';

    if (!empty($_FILES['foto']['name'])) {
        $ext     = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            $msg = 'error:Format foto tidak didukung!';
        } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $msg = 'error:Ukuran foto maksimal 2MB!';
        } else {
            $foto = time() . '_' . $nis . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../../uploads/' . $foto);
        }
    }

    if (!$msg) {
        mysqli_query($conn, "INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, foto) VALUES ($nis, $id_kategori, '$lokasi', '$ket', '$foto')");
        $id_pelaporan = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO aspirasi (id_pelaporan, id_kategori) VALUES ($id_pelaporan, $id_kategori)");
        $msg = 'success:Laporan berhasil dikirim!';
    }
}

$kategori_list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Buat Laporan - Siswa</title>
</head>
<body>

  <b><?= htmlspecialchars($_SESSION['nama']) ?></b> |
  <a href="dashboard.php">Dashboard</a> |
  <a href="submit_aspirasi.php">Buat Laporan</a> |
  <a href="histori.php">Riwayat</a> |
  <a href="../logout.php">Logout</a>

  <hr>

  <h3>Buat Laporan</h3>

  <?php if ($msg): ?>
    <?php [$type, $text] = explode(':', $msg, 2); ?>
    <p style="color:<?= $type == 'success' ? 'green' : 'red' ?>"><?= htmlspecialchars($text) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Kategori:</label><br>
    <select name="id_kategori" required>
      <option value="">-- Pilih kategori --</option>
      <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
      <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['ket_kategori']) ?></option>
      <?php endwhile; ?>
    </select>
    <br><br>

    <label>Lokasi Kejadian:</label><br>
    <input type="text" name="lokasi" placeholder="Contoh: Kelas X-A, Kantin..." required>
    <br><br>

    <label>Keterangan:</label><br>
    <textarea name="ket" rows="5" cols="50" placeholder="Jelaskan dengan detail..." required></textarea>
    <br><br>

    <label>Foto Bukti (opsional, maks 2MB):</label><br>
    <input type="file" name="foto" accept="image/*">
    <br><br>

    <button type="submit" name="submit">Kirim Laporan</button>
  </form>

</body>
</html>
