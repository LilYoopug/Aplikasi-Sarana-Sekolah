<?php
session_start();
require '../config/db.php';

if (isset($_SESSION['role']) && $_SESSION['role'] == 'siswa') {
    header("Location: dashboard.php"); exit;
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis      = trim($_POST['nis']);
    $nama     = trim($_POST['nama']);
    $kelas    = trim($_POST['kelas']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    if (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM siswa WHERE nis = ?");
        mysqli_stmt_bind_param($stmt, 's', $nis);
        mysqli_stmt_execute($stmt);
        $siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($siswa && strtolower(trim($siswa['nama'])) === strtolower($nama) && strtolower(trim($siswa['kelas'])) === strtolower($kelas)) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $upd  = mysqli_prepare($conn, "UPDATE siswa SET password=? WHERE nis=?");
            mysqli_stmt_bind_param($upd, 'ss', $hash, $nis);
            mysqli_stmt_execute($upd);
            mysqli_stmt_close($upd);
            $success = "Password berhasil diubah! Silakan login.";
        } else {
            $error = "NIS, Nama, atau Kelas tidak sesuai.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f5f6fa; font-family:'Segoe UI',sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .box { background:#fff; border-radius:16px; padding:36px; width:100%; max-width:420px; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
        .box h4 { font-weight:700; color:#2c3e50; margin-bottom:4px; }
        .box .sub { color:#7f8c8d; font-size:0.88rem; margin-bottom:24px; }
        .form-label { font-weight:600; font-size:0.83rem; color:#555; }
        .form-control { border-radius:8px; border:1.5px solid #dde1e7; padding:9px 13px; font-size:0.93rem; }
        .form-control:focus { border-color:#2e7d32; box-shadow:0 0 0 3px rgba(46,125,50,0.1); }
        .btn-main { background:linear-gradient(135deg,#1b5e20,#2e7d32); border:none; border-radius:8px; padding:11px; font-weight:600; color:#fff; width:100%; }
        .btn-main:hover { opacity:0.9; color:#fff; }
        .back { text-align:center; margin-top:14px; font-size:0.85rem; }
        .back a { color:#2e7d32; text-decoration:none; font-weight:600; }
    </style>
</head>
<body>
<div class="box">
    <div class="text-center mb-3"><i class="bi bi-key-fill fs-1 text-success"></i></div>
    <h4 class="text-center">Lupa Password</h4>
    <p class="sub text-center">Isi data di bawah untuk reset password</p>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?= $success ?></div>
        <a href="login.php" class="btn btn-main">Login Sekarang</a>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-2">
                <label class="form-label">NIS</label>
                <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control" placeholder="Contoh: X-A" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="confirm" class="form-control" placeholder="Ulangi password baru" required>
            </div>
            <button type="submit" class="btn btn-main">Reset Password</button>
        </form>
    <?php endif; ?>
    <div class="back"><a href="login.php">← Kembali ke Login</a></div>
</div>
</body>
</html>
