<?php
session_start();

if(!isset($_SESSION['nama']) || ($_SESSION['role'] ?? '') !== 'admin'){
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

if(!databaseTerhubung()){
    header("Location: pesanan_admin.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$status = $_POST['status'] ?? 'Diproses';
$statusValid = ['Diproses', 'Diantar', 'Selesai', 'Dibatalkan'];

if($id > 0 && in_array($status, $statusValid)){
    $stmt = mysqli_prepare($conn, "UPDATE pesanan SET status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
}

header("Location: pesanan_admin.php?updated=1");
exit;
?>
