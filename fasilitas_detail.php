<?php
include 'koneksi.php';
$id = $_GET['id'];
$q = mysqli_query($conn,"SELECT * FROM fasilitas WHERE id=$id");
$d = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
  <title><?= $d['nama'] ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
</head>
<body>

<div class="navbar">
  <div class="nav-title">Detail Fasilitas</div>
</div>

<?php include 'sidebar.php'; ?>

<div class="content">
<a href="fasilitas.php" class="btn-back">
  ← Kembali ke Daftar Fasilitas
</a>
  <div class="detail-card">
    <img src="assets/img/fasilitas/<?= $d['gambar'] ?>">

    <h2><?= $d['nama'] ?></h2>
    <p><?= $d['deskripsi'] ?></p>

    <h4>📍 Lokasi Fasilitas</h4>
    <div id="map"></div>

    <a href="peta_wilayah.php?lat=<?= $d['latitude'] ?>&lng=<?= $d['longitude'] ?>" class="btn-detail">
      🗺️ Lihat di Peta
    </a>
  </div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([<?= $d['latitude'] ?>, <?= $d['longitude'] ?>], 16);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
  attribution:'© OpenStreetMap'
}).addTo(map);

L.marker([<?= $d['latitude'] ?>, <?= $d['longitude'] ?>])
 .addTo(map)
 .bindPopup("<?= $d['nama'] ?>");
</script>

</body>
</html>
