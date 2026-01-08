<?php
session_start();
include '../koneksi.php';

// Pastikan yang mengakses adalah admin
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

// Cek apakah ada parameter id
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Ambil nama file gambar dulu supaya bisa dihapus dari folder
    $q = mysqli_query($conn, "SELECT gambar FROM fasilitas WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    if($data['gambar'] && file_exists('../assets/img/fasilitas/'.$data['gambar'])){
        unlink('../assets/img/fasilitas/'.$data['gambar']); // hapus file gambar
    }

    // Hapus record dari database
    mysqli_query($conn, "DELETE FROM fasilitas WHERE id='$id'") or die(mysqli_error($conn));

    // Kembali ke halaman fasilitas
    header("Location: ../fasilitas.php");
    exit;
} else {
    echo "ID fasilitas tidak ditemukan!";
}
?>
