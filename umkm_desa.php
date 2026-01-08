<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>UMKM Desa</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="navbar">
  <div class="nav-title">🏪 UMKM Desa</div>
</div>

<?php include 'sidebar.php'; ?>

<div class="content">
  <div class="page-title">🏪 UMKM Desa</div>

  <?php if(isset($_SESSION['admin'])): ?>
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#tambahUMKMModal">+ Tambah UMKM</button>
  <?php endif; ?>

  <div class="row g-3">
    <?php
    $q = mysqli_query($conn,"SELECT * FROM umkm");
    while($d = mysqli_fetch_assoc($q)):
    ?>
      <div class="col-md-4">
        <div class="card h-100">
          <img src="assets/img/umkm/<?= $d['gambar'] ?>" class="card-img-top" alt="<?= $d['nama'] ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= $d['nama'] ?></h5>
            <p class="card-text"><?= substr($d['deskripsi'],0,80) ?>...</p>
            <a href="umkm_detail.php?id=<?= $d['id'] ?>" class="btn btn-info mb-2">Lihat Selengkapnya →</a>

            <?php if(isset($_SESSION['admin'])): ?>
            <div class="btn-group mt-auto">
              <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editUMKM<?= $d['id'] ?>">Edit</button>
              <a href="admin/umkm_hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

</div>

<!-- MODAL TAMBAH UMKM -->
<?php if(isset($_SESSION['admin'])): ?>
<div class="modal fade" id="tambahUMKMModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah UMKM</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/umkm_tambah.php" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama UMKM</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Kategori</label>
              <input type="text" name="kategori" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Gambar</label>
              <input type="file" name="gambar" class="form-control">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- MODAL EDIT UMKM -->
<?php
$q2 = mysqli_query($conn,"SELECT * FROM umkm");
while($d2 = mysqli_fetch_assoc($q2)):
?>
<div class="modal fade" id="editUMKM<?= $d2['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Edit UMKM</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/umkm_edit.php?id=<?= $d2['id'] ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama UMKM</label>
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
              <label class="form-label">Gambar (kosongkan jika tidak diganti)</label>
              <input type="file" name="gambar" class="form-control">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endwhile; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
