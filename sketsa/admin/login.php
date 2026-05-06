<?php
session_start();
require '../../config/db.php';

if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header("Location: dashboard.php"); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($data && (password_verify($password, $data['password']) || $data['password'] === md5($password))) {
        session_regenerate_id(true);
        $_SESSION['role']     = 'admin';
        $_SESSION['username'] = $data['username'];
        header("Location: dashboard.php"); exit;
    }

    $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin - Sistem Pengaduan Siswa</title>
</head>
<body>

  <h2>Login Admin</h2>

  <?php if ($error): ?>
    <p style="color:red"><?= $error ?></p>
  <?php endif; ?>

  <form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Masuk</button>
  </form>

  <br><a href="../index.php">← Kembali</a>

</body>
</html>
