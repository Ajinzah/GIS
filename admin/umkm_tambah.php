<?php
session_start();
include '../koneksi.php'; 

if(isset($_POST['simpan'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // upload gambar
    $gambar = "";
    if(isset($_FILES['gambar']) && $_FILES['gambar']['name'] != ""){
        $gambar = time().'_'.$_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/img/umkm/'.$gambar);
    }

    $q = mysqli_query($conn, "INSERT INTO umkm (nama, kategori, deskripsi, gambar) 
                              VALUES ('$nama','$kategori','$deskripsi','$gambar')");

    if($q){
        header("Location: ../umkm_desa.php"); // redirect ke halaman UMKM
        exit;
    } else {
        echo "Gagal menambahkan UMKM: ".mysqli_error($conn);
    }
}
?>
