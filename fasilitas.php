<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Fasilitas Desa</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>

<div class="navbar">
  <div class="nav-title">Fasilitas Desa</div>
</div>

<?php include 'sidebar.php'; ?>

<div class="content">

  <div class="page-title">🏫 Fasilitas Desa</div>

  <?php if(isset($_SESSION['admin'])): ?>
    <!-- Tombol Tambah Fasilitas -->
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Fasilitas</button>
  <?php endif; ?>
 <!-- ===== PENCARIAN ===== -->
<div class="mb-3">
  <input type="text" id="searchFasilitas" class="form-control" placeholder="Cari fasilitas...">
</div>

  <div class="fasilitas-grid">
    <?php
    $q = mysqli_query($conn,"SELECT * FROM fasilitas");
    while($d = mysqli_fetch_assoc($q)){
    ?>
      <div class="fasilitas-card">
        <img src="assets/img/fasilitas/<?= $d['gambar'] ?>" alt="">
        <h4><?= $d['nama'] ?></h4>
        <p><?= substr($d['deskripsi'],0,80) ?>...</p>

        <a href="fasilitas_detail.php?id=<?= $d['id'] ?>" class="btn-detail">
          Lihat Selengkapnya →
        </a>

        <?php if(isset($_SESSION['admin'])): ?>
          <div class="btn-group w-100 justify-content-center" >
        <button class="btn btn-warning btn-sm me-1" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#editModal<?= $d['id'] ?>">Edit</button>
        <a href="admin/fasilitas_hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm me-1" style="border-radius: 8px; " onclick="return confirm('Yakin hapus?')">Hapus</a>
    </div>
        <?php endif; ?>
      </div>
    <?php } ?>
  </div>

</div>


<!-- ================= MODAL TAMBAH ================= -->
<?php if(isset($_SESSION['admin'])): ?>
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- lebih besar -->
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Tambah Fasilitas</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/fasilitas_tambah.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama Fasilitas</label>
              <input type="text" name="nama" placeholder="Nama Fasilitas" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Kategori</label>
              <input type="text" name="kategori" placeholder="Kategori" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" placeholder="Deskripsi Fasilitas" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Gambar</label>
              <input type="file" name="gambar" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Latitude</label>
              <input type="text" name="latitude" placeholder="-6.8048" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Longitude</label>
              <input type="text" name="longitude" placeholder="110.6791" class="form-control">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="simpan" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>


<?php
$q2 = mysqli_query($conn,"SELECT * FROM fasilitas");
while($d2 = mysqli_fetch_assoc($q2)):
?>
<div class="modal fade" id="editModal<?= $d2['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- modal besar & tengah -->
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Fasilitas</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/fasilitas_edit.php?id=<?= $d2['id'] ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama Fasilitas</label>
              <input type="text" name="nama" value="<?= $d2['nama'] ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Kategori</label>
              <input type="text" name="kategori" value="<?= $d2['kategori'] ?>" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"><?= $d2['deskripsi'] ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Gambar</label>
              <input type="file" name="gambar" class="form-control">
              <?php if($d2['gambar']): ?>
                <small>Gambar saat ini: <?= $d2['gambar'] ?></small>
                <img src="assets/img/fasilitas/<?= $d2['gambar'] ?>" alt="" style="width:100px; display:block; margin-top:5px; border-radius:5px;">
              <?php endif; ?>
            </div>
            <div class="col-md-3">
              <label class="form-label">Latitude</label>
              <input type="text" name="latitude" value="<?= $d2['latitude'] ?>" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Longitude</label>
              <input type="text" name="longitude" value="<?= $d2['longitude'] ?>" class="form-control">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endwhile; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Pencarian Fasilitas
  const searchInput = document.getElementById('searchFasilitas');
  const fasilitasCards = document.querySelectorAll('.fasilitas-card');

  searchInput.addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();

    fasilitasCards.forEach(card => {
      const name = card.querySelector('h4').textContent.toLowerCase();
      const desc = card.querySelector('p').textContent.toLowerCase();

      if(name.includes(filter) || desc.includes(filter)){
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  });
</script>

</body>
</html>
