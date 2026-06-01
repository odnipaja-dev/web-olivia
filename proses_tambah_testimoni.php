<?php
session_start();

include 'config/koneksi.php';
include 'includes/fungsi_testimoni.php';

if(!databaseTerhubung()){
    header("Location: riwayat_pesanan.php?review_gagal=1");
    exit;
}

pastikanTabelTestimoni();

$orderId = (int) ($_POST['order_id'] ?? 0);
$rating = (int) ($_POST['rating'] ?? 0);
$reviewText = trim($_POST['review_text'] ?? '');

if($orderId <= 0 || $rating < 1 || $rating > 5 || $reviewText === ''){
    header("Location: riwayat_pesanan.php?review_gagal=1");
    exit;
}

$whereAkses = "id='$orderId'";
if(isset($_SESSION['user_id'])){
    $userId = (int) $_SESSION['user_id'];
    $whereAkses .= " AND user_id='$userId'";
}elseif(isset($_SESSION['pesanan_terakhir'])){
    $pesananId = (int) $_SESSION['pesanan_terakhir'];
    $whereAkses .= " AND id='$pesananId'";
}else{
    header("Location: riwayat_pesanan.php?review_gagal=1");
    exit;
}

$pesanan = mysqli_query($conn, "SELECT * FROM pesanan WHERE $whereAkses AND status='Selesai' LIMIT 1");

if(!$pesanan || mysqli_num_rows($pesanan) == 0 || pesananSudahDireview($orderId)){
    header("Location: riwayat_pesanan.php?review_gagal=1");
    exit;
}

$dataPesanan = mysqli_fetch_assoc($pesanan);
$namaPelanggan = $dataPesanan['nama_pelanggan'];

$stmt = mysqli_prepare($conn, "INSERT INTO testimoni
    (order_id, customer_name, rating, review_text, status_review)
    VALUES (?, ?, ?, ?, 'pending')");

mysqli_stmt_bind_param(
    $stmt,
    "isis",
    $orderId,
    $namaPelanggan,
    $rating,
    $reviewText
);

mysqli_stmt_execute($stmt);

header("Location: riwayat_pesanan.php?review=1");
exit;
?>
