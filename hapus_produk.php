<?php

session_start();

if(!isset($_SESSION['nama']) || ($_SESSION['role'] ?? '') !== 'admin'){
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM produk WHERE id='$id'");

$row = mysqli_fetch_assoc($data);

if($row && $row['gambar'] != "" && file_exists("uploads/".$row['gambar'])){
    unlink("uploads/".$row['gambar']);
}

mysqli_query($conn,
"DELETE FROM produk WHERE id='$id'");

header("Location: produk.php");

?>
