<?php

session_start();

if(!isset($_SESSION['nama']) || ($_SESSION['role'] ?? '') !== 'admin'){
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$id = $_POST['id'];
$nama_produk = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];
$gambar_lama = $_POST['gambar_lama'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

if($gambar != ""){

    if($gambar_lama != "" && file_exists("uploads/".$gambar_lama)){
        unlink("uploads/".$gambar_lama);
    }

    move_uploaded_file($tmp, "uploads/".$gambar);

}else{

    $gambar = $gambar_lama;

}

mysqli_query($conn,
"UPDATE produk SET
nama_produk='$nama_produk',
harga='$harga',
stok='$stok',
gambar='$gambar'
WHERE id='$id'");

header("Location: produk.php");

?>
