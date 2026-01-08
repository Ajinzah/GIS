<?php
session_start();
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $usia = (int)$_POST['usia'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $query = "INSERT INTO penduduk (nama, jenis_kelamin, usia, alamat) VALUES ('$nama','$jenis_kelamin',$usia,'$alamat')";
    if(mysqli_query($conn, $query)){
        header("Location: ../data_penduduk.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
