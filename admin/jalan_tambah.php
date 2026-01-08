<?php
session_start();
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $panjang = mysqli_real_escape_string($conn, $_POST['panjang']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $q = mysqli_query($conn, "INSERT INTO jalan (nama, panjang, status) VALUES ('$nama', '$panjang', '$status')");

    if($q){
        header("Location: ../jaringan_jalan.php");
        exit;
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($conn);
    }
} else {
    header("Location: ../jaringan_jalan.php");
    exit;
}
