<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Lokasi</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
  <h2>Data Lokasi</h2>

  <form method="post">
    <input name="nama" placeholder="Nama Lokasi">
    <input name="kategori" placeholder="Kategori">
    <input name="lat" placeholder="Latitude">
    <input name="lng" placeholder="Longitude">
    <button name="simpan">Simpan</button>
  </form>

</div>

</body>
</html>
