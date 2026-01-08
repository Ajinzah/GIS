<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda SIG Desa</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="navbar">
  <div class="nav-title">Sistem Informasi Geografis Desa</div>
</div>

<?php include 'sidebar.php'; ?>

<div class="content">

  <div class="hero">
    <h2>Selamat Datang di Sistem Informasi Geografis Kalinyamatan Jepara</h2>
    <p>
      Sistem Informasi Geografis Desa merupakan aplikasi berbasis web
      yang digunakan untuk menyajikan informasi wilayah secara
      visual dan interaktif guna mendukung pengelolaan data desa
      secara efektif dan akurat.
    </p>
  </div>

  <div class="fitur">
    <div class="fitur-card">
      <span>🗺️</span>
      <h4>Peta Wilayah</h4>
      <p>Peta interaktif wilayah beserta titik lokasi penting.</p>
    </div>

    <div class="fitur-card">
      <span>📍</span>
      <h4>Fasilitas Desa</h4>
      <p>Informasi fasilitas umum secara lengkap.</p>
    </div>

    <div class="fitur-card">
      <span>🛣️</span>
      <h4>Jaringan Jalan</h4>
      <p>Data jaringan jalan yang terstruktur.</p>
    </div>

    <div class="fitur-card">
      <span>🏪</span>
      <h4>UMKM</h4>
      <p>Informasi UMKM untuk mendukung ekonomi lokal.</p>
    </div>

    <div class="fitur-card">
      <span>👥</span>
      <h4>Data Penduduk</h4>
      <p>Data penduduk secara sistematis.</p>
    </div>
  </div>

  <!-- ================== DASHBOARD STATISTIK ================== -->
  <div class="dashboard mt-5">
    <h3>📊 Statistik</h3>
    <div class="row">
  <div class="col-md-6 mb-3">
    <canvas id="fasilitasChart"></canvas>
  </div>

  <!-- Chart Jalan (pie) lebih kecil -->
  <div class="col-md-3 mb-3 d-flex justify-content-center">
    <div style="width:200px; height:200px;">
      <canvas id="jalanChart"></canvas>
    </div>
  </div>

  <!-- Chart UMKM (doughnut) lebih kecil -->
  <div class="col-md-3 mb-3 d-flex justify-content-center">
    <div style="width:200px; height:200px;">
      <canvas id="umkmChart"></canvas>
    </div>
  </div>
</div>

  </div>

  <div class="footer-info mt-4">
    © <?php echo date('Y'); ?> Sistem Informasi Geografis
  </div>

</div>

<?php
include 'koneksi.php';

// Fasilitas
$fasilitas_data = []; $fasilitas_labels = [];
$q = mysqli_query($conn,"SELECT kategori, COUNT(*) as jumlah FROM fasilitas GROUP BY kategori");
while($d = mysqli_fetch_assoc($q)){
    $fasilitas_labels[] = $d['kategori'];
    $fasilitas_data[] = $d['jumlah'];
}

// Jalan
$jalan_data = []; $jalan_labels = [];
$q2 = mysqli_query($conn,"SELECT status, COUNT(*) as jumlah FROM jalan GROUP BY status");
while($d2 = mysqli_fetch_assoc($q2)){
    $jalan_labels[] = $d2['status'];
    $jalan_data[] = $d2['jumlah'];
}

// UMKM
$umkm_data = []; $umkm_labels = [];
$q3 = mysqli_query($conn,"SELECT kategori, COUNT(*) as jumlah FROM umkm GROUP BY kategori");
while($d3 = mysqli_fetch_assoc($q3)){
    $umkm_labels[] = $d3['kategori'];
    $umkm_data[] = $d3['jumlah'];
}
?>

<script>
// Chart Fasilitas
new Chart(document.getElementById('fasilitasChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($fasilitas_labels) ?>,
        datasets: [{
            label: 'Jumlah Fasilitas',
            data: <?= json_encode($fasilitas_data) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    },
    options: { responsive: true }
});

// Chart Jalan
new Chart(document.getElementById('jalanChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($jalan_labels) ?>,
        datasets: [{
            label: 'Status Jalan',
            data: <?= json_encode($jalan_data) ?>,
            backgroundColor: ['#28a745', '#ffc107', '#dc3545']
        }]
    },
    options: { responsive: true }
});

// Chart UMKM
new Chart(document.getElementById('umkmChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($umkm_labels) ?>,
        datasets: [{
            label: 'UMKM per Kategori',
            data: <?= json_encode($umkm_data) ?>,
            backgroundColor: ['#007bff','#fd7e14','#6f42c1','#20c997']
        }]
    },
    options: { responsive: true }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
