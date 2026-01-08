<?php
session_start();
include 'koneksi.php';

// Ambil ID dari query string
if(!isset($_GET['id'])) {
    echo "ID UMKM tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']); // amankan input
$q = mysqli_query($conn, "SELECT * FROM umkm WHERE id = $id");
$d = mysqli_fetch_assoc($q);

if(!$d){
    echo "Data UMKM tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $d['nama'] ?> - Detail UMKM</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="navbar">
  <div class="nav-title">UMKM Desa</div>
</div>

<?php include 'sidebar.php'; ?>

<div class="content">
    <a href="umkm_desa.php" class="btn btn-secondary mb-3">&larr; Kembali</a>
    
    <div class="card mb-3" style="max-width: 800px;">
      <div class="row g-0">
        <div class="col-md-4">
          <img src="assets/img/umkm/<?= $d['gambar'] ?>" class="img-fluid rounded-start" alt="<?= $d['nama'] ?>">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title"><?= $d['nama'] ?></h5>
            <p class="card-text"><?= $d['deskripsi'] ?></p>
            <p class="card-text"><small class="text-muted">Lokasi: <a href="peta_wilayah.php?lat=<?= $d['latitude'] ?>&lng=<?= $d['longitude'] ?>">Lihat di Peta</a></small></p>
          </div>
        </div>
      </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
