<?php
session_start();
include '../koneksi.php';

if(isset($_POST['update'])){
    $id = (int)$_GET['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $usia = (int)$_POST['usia'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $query = "UPDATE penduduk SET nama='$nama', jenis_kelamin='$jenis_kelamin', usia=$usia, alamat='$alamat' WHERE id=$id";
    if(mysqli_query($conn, $query)){
        header("Location: ../data_penduduk.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
