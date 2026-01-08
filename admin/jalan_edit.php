<?php
session_start();
include '../koneksi.php';

if(isset($_POST['update']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $panjang = mysqli_real_escape_string($conn, $_POST['panjang']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $q = mysqli_query($conn, "UPDATE jalan SET nama='$nama', panjang='$panjang', status='$status' WHERE id=$id");

    if($q){
        header("Location: ../jaringan_jalan.php");
        exit;
    } else {
        echo "Gagal update data: " . mysqli_error($conn);
    }
} else {
    header("Location: ../jaringan_jalan.php");
    exit;
}
