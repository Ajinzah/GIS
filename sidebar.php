<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>SIG Desa</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
  <div class="nav-title">Sistem Informasi Geografis Desa</div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
  <a href="index.php">🏠 Beranda</a>
  <a href="peta_wilayah.php">🗺️ Peta Wilayah</a>
  <a href="fasilitas.php">📍 Fasilitas Desa</a>
  <a href="jaringan_jalan.php">🛣️ Jaringan Jalan</a>
  <a href="umkm_desa.php">🏪 UMKM</a>
  <a href="data_penduduk.php">👥 Penduduk</a>

 
  <div class="sidebar-admin">
    <?php if(!isset($_SESSION['admin'])): ?>
      <a href="admin/login.php" title="Login Admin">⚙️</a>
    <?php else: ?>
      <a href="admin/logout.php" title="Logout">🚪</a>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
