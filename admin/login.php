<?php
session_start();
include '../koneksi.php';

if(isset($_POST['login'])){

  $username = $_POST['username'];
  $password = $_POST['password'];

  $q = mysqli_query($conn, "SELECT * FROM users 
                            WHERE username='$username' 
                            AND password='$password'");

  if(mysqli_num_rows($q) > 0){
    $_SESSION['admin'] = $username;
    header("Location: ../index.php");
    exit;
  } else {
    $error = "Username atau password salah";
  }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">

<div class="login-card">
  <h2>🔐 Login Admin</h2>
  <p class="login-sub">Sistem Informasi Geografis Desa</p>

  <?php if(isset($error)): ?>
    <div class="error"><?= $error ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Masuk</button>
  </form>

  <a href="../index.php" class="back-btn">← Kembali ke Halaman Publik</a>
</div>

</body>

</html>
