<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['update'])){
    $id = $_GET['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // Jika ada gambar diubah
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $file_name = time().'_'.$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../assets/img/fasilitas/".$file_name);
        $q = mysqli_query($conn,"UPDATE fasilitas SET 
            nama='$nama', kategori='$kategori', deskripsi='$deskripsi', 
            latitude='$latitude', longitude='$longitude', gambar='$file_name' 
            WHERE id='$id'");
    } else {
        $q = mysqli_query($conn,"UPDATE fasilitas SET 
            nama='$nama', kategori='$kategori', deskripsi='$deskripsi', 
            latitude='$latitude', longitude='$longitude' 
            WHERE id='$id'");
    }

    if($q){
        header("Location: ../fasilitas.php");
        exit;
    } else {
        echo "Gagal update: ".mysqli_error($conn);
    }
}
?>
