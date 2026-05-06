<?php
session_start();

if (isset($_SESSION['role'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'siswa/dashboard.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sistem Pengaduan Siswa</title>
</head>
<body>

  <h2>Sistem Pengaduan Siswa</h2>
  <p>Silakan pilih login sesuai peran Anda:</p>

  <a href="admin/login.php"><button>Login Admin</button></a>
  &nbsp;
  <a href="siswa/login.php"><button>Login Siswa</button></a>

</body>
</html>
