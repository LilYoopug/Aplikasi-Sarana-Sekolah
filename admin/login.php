<?php
session_start();
require '../config/db.php';

if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header("Location: dashboard.php"); exit;
}

$error = '';

if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['login_lockout'])) $_SESSION['login_lockout'] = 0;

$lockout_duration = 15 * 60;
$max_attempts = 5;
$is_locked = ($_SESSION['login_attempts'] >= $max_attempts && (time() - $_SESSION['login_lockout']) < $lockout_duration);

if ($is_locked) {
    $sisa = $lockout_duration - (time() - $_SESSION['login_lockout']);
    $error = "Terlalu banyak percobaan login. Coba lagi dalam " . ceil($sisa / 60) . " menit.";
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$is_locked) {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "Request tidak valid. Silakan coba lagi.";
    } else {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($result && $data = mysqli_fetch_assoc($result)) {
            $stored = $data['password'];
            $valid = password_verify($password, $stored) || ($stored === md5($password));
            if ($valid) {
                if ($stored === md5($password)) {
                    $new_hash = password_hash($password, PASSWORD_BCRYPT);
                    $upd = mysqli_prepare($conn, "UPDATE admin SET password=? WHERE username=?");
                    mysqli_stmt_bind_param($upd, 'ss', $new_hash, $username);
                    mysqli_stmt_execute($upd);
                }
                $_SESSION['login_attempts'] = 0;
                session_regenerate_id(true);
                $_SESSION['role']     = 'admin';
                $_SESSION['username'] = $data['username'];
                header("Location: dashboard.php"); exit;
            }
        }
        mysqli_stmt_close($stmt);

        $_SESSION['login_attempts']++;
        $_SESSION['login_lockout'] = time();
        $sisa_coba = $max_attempts - $_SESSION['login_attempts'];
        $error = "Username atau password salah!" . ($sisa_coba > 0 ? " Sisa percobaan: $sisa_coba." : " Akun dikunci 15 menit.");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Pengaduan Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; display:flex; background:#f5f6fa; font-family:'Segoe UI',sans-serif; }
        .left-panel { width:45%; background:linear-gradient(145deg,#1b5e20,#2e7d32); display:flex; flex-direction:column; align-items:center; justify-content:center; padding:40px; color:white; }
        .left-panel .icon-wrap { width:100px; height:100px; background:rgba(255,255,255,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin-bottom:24px; font-size:48px; }
        .left-panel h2 { font-weight:700; font-size:1.8rem; text-align:center; margin-bottom:12px; }
        .left-panel p { opacity:0.85; text-align:center; font-size:0.95rem; line-height:1.6; }
        .feature-list { list-style:none; padding:0; margin-top:24px; width:100%; }
        .feature-list li { display:flex; align-items:center; gap:10px; padding:8px 0; font-size:0.9rem; opacity:0.9; border-bottom:1px solid rgba(255,255,255,0.15); }
        .right-panel { flex:1; display:flex; align-items:center; justify-content:center; padding:40px; }
        .login-box { width:100%; max-width:420px; }
        .login-box h3 { font-weight:700; color:#2c3e50; margin-bottom:6px; }
        .login-box .subtitle { color:#7f8c8d; font-size:0.9rem; margin-bottom:28px; }
        .form-label { font-weight:600; font-size:0.85rem; color:#555; }
        .form-control { border-radius:8px; border:1.5px solid #dde1e7; padding:10px 14px; font-size:0.95rem; transition:border-color 0.2s; }
        .form-control:focus { border-color:#2e7d32; box-shadow:0 0 0 3px rgba(46,125,50,0.12); }
        .input-group-text { background:#f8f9fa; border:1.5px solid #dde1e7; border-radius:8px 0 0 8px; color:#2e7d32; }
        .input-group .form-control { border-radius:0 8px 8px 0; border-left:none; }
        .btn-login { background:linear-gradient(135deg,#1b5e20,#2e7d32); border:none; border-radius:10px; padding:12px; font-size:1rem; font-weight:600; color:white; width:100%; transition:opacity 0.2s,transform 0.1s; }
        .btn-login:hover { opacity:0.92; transform:translateY(-1px); color:white; }
        .back-link { text-align:center; margin-top:16px; font-size:0.85rem; }
        .back-link a { color:#2e7d32; text-decoration:none; font-weight:600; }
        @media (max-width:768px) { .left-panel { display:none; } }
    </style>
</head>
<body>

<div class="left-panel">
    <div class="icon-wrap"><i class="bi bi-shield-lock-fill"></i></div>
    <h2>Admin Panel</h2>
    <p>Kelola pengaduan siswa, data pengguna, dan kategori laporan melalui panel admin.</p>
    <ul class="feature-list">
        <li><i class="bi bi-megaphone"></i> Kelola semua pengaduan</li>
        <li><i class="bi bi-people"></i> Manajemen data siswa</li>
        <li><i class="bi bi-tags"></i> Pengaturan kategori</li>
        <li><i class="bi bi-clock-history"></i> Histori & laporan</li>
    </ul>
</div>

<div class="right-panel">
    <div class="login-box">
        <h3>Login Admin 🔐</h3>
        <p class="subtitle">Masukkan kredensial admin Anda</p>

        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password" required>
                    <button type="button" class="btn btn-outline-secondary" style="border-radius:0 8px 8px 0;border:1.5px solid #dde1e7;border-left:none" onclick="togglePass()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk sebagai Admin
            </button>
        </form>
        <div style="text-align:center;margin-top:12px;font-size:0.85rem;">
            <a href="forgot_password.php" style="color:#2e7d32;text-decoration:none;font-weight:600;"><i class="bi bi-key me-1"></i>Lupa Password?</a>
        </div>
        <div style="text-align:center;margin-top:16px;font-size:0.82rem;color:#adb5bd">
            Login sebagai Siswa? <a href="../login.php" style="color:#2e7d32;font-weight:600;text-decoration:none">Klik di sini</a>
        </div>
    </div>
</div>

<script>
    function togglePass() {
        const inp = document.getElementById('passwordInput');
        const icon = document.getElementById('eyeIcon');
        if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi bi-eye-slash'; }
        else { inp.type = 'password'; icon.className = 'bi bi-eye'; }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
