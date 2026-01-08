<?php
session_start();
include '../koneksi.php';

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $q = mysqli_query($conn, "DELETE FROM jalan WHERE id=$id");
    header("Location: ../jaringan_jalan.php");
    exit;
} else {
    header("Location: ../jaringan_jalan.php");
    exit;
}
