<?php
session_start();
include '../koneksi.php';

$id = $_GET['id'];
if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $gambar_sql = "";
    if(isset($_FILES['gambar']) && $_FILES['gambar']['name'] != ""){
        $gambar = time().'_'.$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/img/umkm/'.$gambar);
        $gambar_sql = ", gambar='$gambar'";
    }

    $q = mysqli_query($conn, "UPDATE umkm SET 
        nama='$nama',
        kategori='$kategori',
        deskripsi='$deskripsi'
        $gambar_sql
        WHERE id='$id'");

    if($q){
        header("Location: ../umkm_desa.php");
    } else {
        echo "Gagal update: ".mysqli_error($conn);
    }
}
?>
