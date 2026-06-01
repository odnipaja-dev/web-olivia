<?php

session_start();

if(!isset($_SESSION['nama']) || ($_SESSION['role'] ?? '') !== 'admin'){
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$nama_produk = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file(
    $tmp,
    "uploads/" . $gambar
);

mysqli_query($conn,
"INSERT INTO produk
(nama_produk, harga, stok, gambar)
VALUES
('$nama_produk','$harga','$stok','$gambar')
");

header("Location: produk.php");

?>
