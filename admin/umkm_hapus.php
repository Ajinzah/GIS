<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
$q = mysqli_query($conn, "DELETE FROM umkm WHERE id='$id'");

if($q){
    header("Location: ../umkm_desa.php");
} else {
    echo "Gagal hapus: ".mysqli_error($conn);
}
?>
