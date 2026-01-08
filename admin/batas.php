<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO lahan VALUES(
      '',
      '$_POST[jenis]',
      '$_POST[koordinat]'
    )");
    header("Location: dashboard.php");
}
?>

<form method="post">
<select name="jenis">
  <option>Sawah</option>
  <option>Permukiman</option>
</select><br>
<textarea name="koordinat"
 placeholder='[[lat,lng],[lat,lng],[lat,lng]]'></textarea><br>
<button name="simpan">Simpan</button>
</form>
