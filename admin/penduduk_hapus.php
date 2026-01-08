<?php
session_start();
include '../koneksi.php';

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $query = "DELETE FROM penduduk WHERE id=$id";
    if(mysqli_query($conn, $query)){
        header("Location: ../data_penduduk.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
