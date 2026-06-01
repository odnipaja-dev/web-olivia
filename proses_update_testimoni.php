<?php
session_start();

if(!isset($_SESSION['nama']) || ($_SESSION['role'] ?? '') !== 'admin'){
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';
include 'includes/fungsi_testimoni.php';

if(!databaseTerhubung()){
    header("Location: testimoni_admin.php");
    exit;
}

pastikanTabelTestimoni();

$id = (int) ($_POST['id'] ?? 0);
$statusReview = $_POST['status_review'] ?? 'pending';
$statusValid = ['pending', 'approved', 'hidden'];
$isFeatured = isset($_POST['is_featured']) ? 1 : 0;

if($id > 0 && in_array($statusReview, $statusValid)){
    $stmt = mysqli_prepare($conn, "UPDATE testimoni SET status_review=?, is_featured=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sii", $statusReview, $isFeatured, $id);
    mysqli_stmt_execute($stmt);
}

header("Location: testimoni_admin.php?updated=1");
exit;
?>
