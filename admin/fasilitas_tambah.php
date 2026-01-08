<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

    // upload gambar
    $gambar = '';
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_name = time() . "." . $ext;
        move_uploaded_file($file_tmp, "../assets/img/fasilitas/" . $new_name);
        $gambar = $new_name;
    }

    // insert ke database
    $sql = "INSERT INTO fasilitas (nama,kategori,deskripsi,gambar,latitude,longitude) 
            VALUES ('$nama','$kategori','$deskripsi','$gambar','$latitude','$longitude')";
    if(mysqli_query($conn, $sql)){
        header("Location: ../fasilitas.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
