<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Penduduk Desa</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="navbar">
  <div class="nav-title">👨‍👩‍👧‍👦 Data Penduduk Desa</div>
</div>

<?php include 'sidebar.php'; ?>

<div class="content">

  <div class="page-title">👨‍👩‍👧‍👦 Data Penduduk Desa</div>

  <?php if(isset($_SESSION['admin'])): ?>
    <!-- Tombol Tambah Penduduk -->
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#tambahPendudukModal">+ Tambah Penduduk</button>
  <?php endif; ?>
 <!-- ===== PENCARIAN ===== -->
<div class="mb-3">
  <input type="text" id="searchPenduduk" class="form-control" placeholder="Cari penduduk...">
</div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Nama</th>
        <th>Jenis Kelamin</th>
        <th>Usia</th>
        <th>Alamat</th>
        <?php if(isset($_SESSION['admin'])) echo "<th>Aksi</th>"; ?>
      </tr>
    </thead>
    <tbody>
      <?php
      $q = mysqli_query($conn,"SELECT * FROM penduduk");
      while($d = mysqli_fetch_assoc($q)):
      ?>
      <tr>
        <td><?= $d['nama'] ?></td>
        <td><?= $d['jenis_kelamin'] ?></td>
        <td><?= $d['usia'] ?></td>
        <td><?= $d['alamat'] ?></td>
        <?php if(isset($_SESSION['admin'])): ?>
        <td>
          <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPenduduk<?= $d['id'] ?>">Edit</button>
          <a href="admin/penduduk_hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
        <?php endif; ?>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</div>

<!-- ================= MODAL TAMBAH PENDUDUK ================= -->
<?php if(isset($_SESSION['admin'])): ?>
<div class="modal fade" id="tambahPendudukModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Penduduk</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/penduduk_tambah.php" method="post">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select" required>
                <option value="">Pilih</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Usia</label>
              <input type="number" name="usia" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Alamat</label>
              <input type="text" name="alamat" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ================= MODAL EDIT PENDUDUK ================= -->
<?php
$q2 = mysqli_query($conn,"SELECT * FROM penduduk");
while($d2 = mysqli_fetch_assoc($q2)):
?>
<div class="modal fade" id="editPenduduk<?= $d2['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Edit Penduduk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/penduduk_edit.php?id=<?= $d2['id'] ?>" method="post">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input type="text" name="nama" value="<?= $d2['nama'] ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select" required>
                <option value="Laki-laki" <?= $d2['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $d2['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Usia</label>
              <input type="number" name="usia" value="<?= $d2['usia'] ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Alamat</label>
              <input type="text" name="alamat" value="<?= $d2['alamat'] ?>" class="form-control" required>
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
<script>
  // Pencarian Penduduk
  const searchPendudukInput = document.getElementById('searchPenduduk');
  const tableRows = document.querySelectorAll('table tbody tr');

  searchPendudukInput.addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();

    tableRows.forEach(row => {
      const cells = row.querySelectorAll('td');
      let match = false;

      cells.forEach(cell => {
        if(cell.textContent.toLowerCase().includes(filter)){
          match = true;
        }
      });

      if(match){
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });
</script>

</body>
</html>
