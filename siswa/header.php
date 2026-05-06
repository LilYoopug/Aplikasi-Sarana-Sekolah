<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --green: #2e7d32;
            --green-dark: #1b5e20;
            --green-light: #e8f5e9;
        }
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f0f4f0;
            color: #1a1a1a;
            min-height: 100vh;
            padding-bottom: 70px;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2ebe2;
            padding: 0 20px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar .brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .topbar .brand-icon {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--green-dark), var(--green));
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1rem;
        }
        .topbar .brand-text {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--green-dark);
        }
        .topbar .user-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--green-dark), var(--green));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 0.85rem;
            text-decoration: none;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: 62px;
            background: #fff;
            border-top: 1px solid #e2ebe2;
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 100;
        }
        .bottom-nav a {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            text-decoration: none;
            color: #adb5bd;
            font-size: 0.68rem;
            font-weight: 500;
            flex: 1;
            padding: 8px 0;
            transition: color 0.15s;
        }
        .bottom-nav a i { font-size: 1.3rem; }
        .bottom-nav a.active { color: var(--green); }
        .bottom-nav a:hover { color: var(--green); }
        .bottom-nav .nav-fab {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--green-dark), var(--green));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 1.4rem;
            box-shadow: 0 4px 12px rgba(46,125,50,0.4);
            margin-bottom: 10px;
            text-decoration: none;
            flex: none;
        }
        .bottom-nav .nav-fab:hover { background: var(--green-dark); }

        .main-content { padding: 24px 20px; max-width: 960px; margin: 0 auto; min-height: calc(100vh - 54px - 62px); }
        .card {
            background: #fff;
            border: 1px solid #e2ebe2;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(46,125,50,0.06);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #e2ebe2;
            border-radius: 12px 12px 0 0 !important;
            padding: 14px 18px;
            font-weight: 600;
            font-size: 0.88rem;
            color: #333;
        }
        .btn-primary {
            background: var(--green) !important;
            border-color: var(--green) !important;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .btn-primary:hover { background: var(--green-dark) !important; border-color: var(--green-dark) !important; }
        .btn-secondary {
            background: #fff !important;
            border-color: var(--green) !important;
            color: var(--green) !important;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .btn-secondary:hover { background: var(--green-light) !important; border-color: var(--green) !important; color: var(--green-dark) !important; }
        .form-control:focus, .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 0.15rem rgba(46,125,50,0.15);
        }
        .page-title { font-size: 1.15rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px; }
        .page-sub { font-size: 0.8rem; color: #adb5bd; margin-bottom: 22px; }
        .section-label {
            font-size: 0.72rem; font-weight: 700; color: #adb5bd;
            text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="topbar">
    <a href="dashboard.php" class="brand">
        <div class="brand-icon"><i class="bi bi-megaphone-fill"></i></div>
        <span class="brand-text">Pengaduan Siswa</span>
    </a>
    <a href="../logout.php" class="user-avatar" title="Logout">
        <?= strtoupper(substr($_SESSION['nama'],0,1)) ?>
    </a>
</div>

<div class="main-content">
