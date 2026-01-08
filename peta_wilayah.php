<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peta Wilayah Desa</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>
<body>
<div class="navbar">
  <div class="nav-title">Pemetaan Wilayah Desa</div>
</div>
<?php include 'sidebar.php'; ?>

<div class="content">
  <h2>Peta Wilayah Desa</h2>
  <div id="map" style="height:600px;"></div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([-6.8048, 110.6791], 14);

// TileLayer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© OpenStreetMap'
}).addTo(map);

// Layer group
var fasilitasLayer = L.layerGroup().addTo(map);
var jalanLayer = L.layerGroup().addTo(map);
var umkmLayer = L.layerGroup().addTo(map);

// Fasilitas
<?php
$q = mysqli_query($conn,"SELECT * FROM fasilitas");
while($d = mysqli_fetch_assoc($q)){
  $foto = $d['gambar'] ? "assets/img/fasilitas/{$d['gambar']}" : "";
  echo "L.marker([{$d['latitude']}, {$d['longitude']}])
        .bindPopup(`<b>{$d['nama']}</b><br><img src='{$foto}' style='width:100px'><br>
                    <a href='fasilitas.php'>Lihat Detail</a>`)
        .addTo(fasilitasLayer);";
}
?>

// UMKM
<?php
$q = mysqli_query($conn,"SELECT * FROM umkm");
while($d = mysqli_fetch_assoc($q)){
  $foto = $d['gambar'] ? "assets/img/umkm/{$d['gambar']}" : "";
  echo "L.marker([{$d['latitude']}, {$d['longitude']}], {icon: L.icon({iconUrl:'https://cdn-icons-png.flaticon.com/512/1046/1046851.png', iconSize:[30,30]})})
        .bindPopup(`<b>{$d['nama']}</b><br><img src='{$foto}' style='width:100px'><br>
                    <a href='umkm.php'>Lihat Detail</a>`)
        .addTo(umkmLayer);";
}
?>

// Layer control
var overlayMaps = {
  "Fasilitas": fasilitasLayer,
  "UMKM": umkmLayer
};

L.control.layers(null, overlayMaps).addTo(map);
</script>
</body>
</html>
