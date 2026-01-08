<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Jaringan Jalan Desa</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="navbar">
  <div class="nav-title">🛣️ Jaringan Jalan Desa</div>
</div>

<?php include 'sidebar.php'; ?>

<div class="content">

  <div class="page-title">🛣️ Jaringan Jalan Desa</div>

  <?php if(isset($_SESSION['admin'])): ?>
    <!-- Tombol Tambah Jalan -->
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#tambahJalanModal">+ Tambah Jalan</button>
  <?php endif; ?>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Nama Jalan</th>
        <th>Panjang (m)</th>
        <th>Status</th>
        <?php if(isset($_SESSION['admin'])) echo "<th>Aksi</th>"; ?>
      </tr>
    </thead>
    <tbody>
      <?php
      $q = mysqli_query($conn,"SELECT * FROM jalan");
      while($d = mysqli_fetch_assoc($q)){
        echo "<tr>
                <td>{$d['nama']}</td>
                <td>{$d['panjang']}</td>
                <td>{$d['status']}</td>";
        if(isset($_SESSION['admin'])){
          echo "<td>
                  <button class='btn btn-warning btn-sm' data-bs-toggle='modal' data-bs-target='#editJalan{$d['id']}'>Edit</button>
                  <a href='admin/jalan_hapus.php?id={$d['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                </td>";
        }
        echo "</tr>";
      }
      ?>
    </tbody>
  </table>

</div>

<!-- ================= MODAL TAMBAH JALAN ================= -->
<?php if(isset($_SESSION['admin'])): ?>
<div class="modal fade" id="tambahJalanModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Jalan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/jalan_tambah.php" method="post">
        <div class="modal-body">
          <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Jalan" required>
          <input type="number" name="panjang" class="form-control mb-2" placeholder="Panjang (m)" required>
          <input type="text" name="status" class="form-control mb-2" placeholder="Status (Aspal / Tanah / Lainnya)" required>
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

<!-- ================= MODAL EDIT JALAN ================= -->
<?php
$q2 = mysqli_query($conn,"SELECT * FROM jalan");
while($d2 = mysqli_fetch_assoc($q2)):
?>
<div class="modal fade" id="editJalan<?= $d2['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Edit Jalan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="admin/jalan_edit.php?id=<?= $d2['id'] ?>" method="post">
        <div class="modal-body">
          <input type="text" name="nama" value="<?= $d2['nama'] ?>" class="form-control mb-2" placeholder="Nama Jalan" required>
          <input type="number" name="panjang" value="<?= $d2['panjang'] ?>" class="form-control mb-2" placeholder="Panjang (m)" required>
          <input type="text" name="status" value="<?= $d2['status'] ?>" class="form-control mb-2" placeholder="Status (Aspal / Tanah / Lainnya)" required>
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
