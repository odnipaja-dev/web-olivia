<?php
session_start();

include 'config/koneksi.php';

if(!databaseTerhubung()){
    header("Location: riwayat_pesanan.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$whereUser = "";

if(isset($_SESSION['user_id'])){
    $userId = (int) $_SESSION['user_id'];
    $whereUser = "AND user_id='$userId'";
}elseif(isset($_SESSION['pesanan_terakhir'])){
    $pesananId = (int) $_SESSION['pesanan_terakhir'];
    $whereUser = "AND id='$pesananId'";
}else{
    header("Location: riwayat_pesanan.php");
    exit;
}

if($id > 0){
    mysqli_query($conn, "UPDATE pesanan SET status='Dibatalkan' WHERE id='$id' AND status='Diproses' $whereUser");
}

header("Location: riwayat_pesanan.php?cancel=1");
exit;
?>
