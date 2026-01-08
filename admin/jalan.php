<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO jalan VALUES(
      '',
      '$_POST[nama]',
      '$_POST[koordinat]'
    )");
    header("Location: dashboard.php");
}
?>

<form method="post">
<input name="nama" placeholder="Nama Jalan"><br>
<textarea name="koordinat"
 placeholder='[[lat,lng],[lat,lng]]'></textarea><br>
<button name="simpan">Simpan</button>
</form>
