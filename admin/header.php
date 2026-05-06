<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sistem Pengaduan Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--sidebar-w:240px;--sidebar-bg:#b71c1c;--sidebar-hover:#ef5350;--sidebar-active:#ff5252;--topbar-h:56px}
        body{font-family:'Segoe UI',sans-serif;background:#fff5f5;margin:0}
        /* Sidebar */
        .sidebar{position:fixed;top:0;left:0;width:var(--sidebar-w);height:100vh;background:var(--sidebar-bg);display:flex;flex-direction:column;z-index:200;transition:width .25s}
        .sidebar-brand{display:flex;align-items:center;gap:10px;padding:18px 20px;border-bottom:1px solid rgba(255,255,255,.07);text-decoration:none}
        .sidebar-brand .brand-icon{width:36px;height:36px;background:linear-gradient(135deg,#ef5350,#ffcdd2);border-radius:9px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0}
        .sidebar-brand .brand-text{color:#fff;font-weight:700;font-size:.9rem;line-height:1.2}
        .sidebar-brand .brand-text small{color:#ffcdd2;font-size:.7rem;font-weight:400;display:block}
        .sidebar-nav{flex:1;padding:12px 0;overflow-y:auto}
        .nav-section{padding:8px 20px 4px;font-size:.65rem;font-weight:700;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:.8px}
        .sidebar-nav a{display:flex;align-items:center;gap:10px;padding:9px 20px;color:rgba(255,255,255,.65);font-size:.84rem;font-weight:500;text-decoration:none;transition:all .15s;border-left:3px solid transparent;margin:1px 0}
        .sidebar-nav a i{font-size:1rem;width:18px;text-align:center}
        .sidebar-nav a:hover{background:rgba(255,255,255,.07);color:#fff;border-left-color:rgba(255,255,255,.2)}
        .sidebar-nav a.active{background:rgba(255,82,82,.25);color:#ffcdd2;border-left-color:#ff5252;font-weight:600}
        .sidebar-footer{padding:14px 20px;border-top:1px solid rgba(255,255,255,.07)}
        .sidebar-footer a{display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.5);font-size:.82rem;text-decoration:none;padding:7px 0;transition:color .15s}
        .sidebar-footer a:hover{color:#ffcdd2}
        /* Topbar */
        .topbar{position:fixed;top:0;left:var(--sidebar-w);right:0;height:var(--topbar-h);background:#fff;border-bottom:1px solid #ffcdd2;display:flex;align-items:center;justify-content:space-between;padding:0 24px;z-index:100}
        .topbar .page-title{font-size:.95rem;font-weight:700;color:#e53935}
        .topbar .user-pill{display:flex;align-items:center;gap:8px;background:#ffebee;border-radius:20px;padding:5px 12px 5px 6px}
        .topbar .avatar{width:30px;height:30px;background:linear-gradient(135deg,#ef5350,#ff5252);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.78rem;font-weight:700}
        .topbar .user-pill span{font-size:.82rem;font-weight:600;color:#e53935}
        /* Main */
        .main-wrapper{margin-left:var(--sidebar-w);padding-top:var(--topbar-h)}
        .main-content{padding:28px 28px}
        /* Cards */
        .card{border:none;border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,.07)}
        .card-header{background:#fff;border-bottom:1px solid #ffcdd2;border-radius:12px 12px 0 0!important;padding:14px 20px;font-weight:700;color:#e53935}
        .stat-card{border-radius:14px;padding:20px;color:#fff;position:relative;overflow:hidden}
        .stat-card .stat-icon{font-size:2.5rem;opacity:.2;position:absolute;right:16px;bottom:10px}
        .stat-card h6{font-size:.8rem;opacity:.85;margin-bottom:6px}
        .stat-card h2{font-size:2rem;font-weight:800;margin:0}
        .table th{font-size:.78rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px}
        .table td{font-size:.88rem;vertical-align:middle}
        .badge{font-size:.75rem;padding:5px 10px;border-radius:20px}
        .btn-sm{border-radius:7px}
        .btn-primary{background:#b71c1c!important;border-color:#b71c1c!important;color:#fff!important}
        .btn-primary:hover{background:#7f0000!important;border-color:#7f0000!important}
        .btn-secondary{background:#fff!important;border:1px solid #b71c1c!important;color:#b71c1c!important}
        .btn-secondary:hover{background:#ffebee!important}
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <a href="dashboard.php" class="sidebar-brand">
        <div class="brand-icon" style="background:linear-gradient(135deg,#ef5350,#ffcdd2)"><i class="bi bi-megaphone-fill"></i></div>
        <div class="brand-text">Sistem Pengaduan <small>Admin Panel</small></div>
    </a>
    <nav class="sidebar-nav">
        <div class="nav-section">Menu Utama</div>
        <a href="dashboard.php" class="<?= $current_page=='dashboard.php'?'active':'' ?>">
            <i class="bi bi-grid-1x2<?= $current_page=='dashboard.php'?'-fill':'' ?>"></i> Dashboard
        </a>
        <a href="aspirasi.php" class="<?= $current_page=='aspirasi.php'?'active':'' ?>">
            <i class="bi bi-megaphone<?= $current_page=='aspirasi.php'?'-fill':'' ?>"></i> Pengaduan
        </a>
        <div class="nav-section">Manajemen</div>
        <a href="siswa.php" class="<?= $current_page=='siswa.php'?'active':'' ?>">
            <i class="bi bi-people<?= $current_page=='siswa.php'?'-fill':'' ?>"></i> Data Siswa
        </a>
        <a href="kategori.php" class="<?= $current_page=='kategori.php'?'active':'' ?>">
            <i class="bi bi-tags<?= $current_page=='kategori.php'?'-fill':'' ?>"></i> Kategori
        </a>
        <div class="nav-section">Laporan</div>
        <a href="histori.php" class="<?= $current_page=='histori.php'?'active':'' ?>">
            <i class="bi bi-clock-history"></i> Histori
        </a>
        <a href="laporan.php" class="<?= $current_page=='laporan.php'?'active':'' ?>">
            <i class="bi bi-file-earmark-pdf<?= $current_page=='laporan.php'?'-fill':'' ?>"></i> Laporan PDF
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div class="avatar" style="width:30px;height:30px;background:linear-gradient(135deg,#ef5350,#ff5252);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.75rem;font-weight:700">
                <?= strtoupper(substr($_SESSION['username'],0,1)) ?>
            </div>
            <span style="color:rgba(255,255,255,.7);font-size:.82rem;font-weight:600"><?= htmlspecialchars($_SESSION['username']) ?></span>
        </div>
        <a href="../logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</aside>

<!-- Topbar -->
<div class="topbar">
    <span class="page-title">
        <?php
        $titles = ['dashboard.php'=>'Dashboard','aspirasi.php'=>'Pengaduan','siswa.php'=>'Data Siswa','kategori.php'=>'Kategori','histori.php'=>'Histori','laporan.php'=>'Laporan PDF'];
        echo $titles[$current_page] ?? 'Admin Panel';
        ?>
    </span>
    <div class="user-pill">
        <div class="avatar"><?= strtoupper(substr($_SESSION['username'],0,1)) ?></div>
        <span><?= htmlspecialchars($_SESSION['username']) ?></span>
    </div>
</div>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <div class="main-content">
