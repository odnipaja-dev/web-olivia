<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
    exit;
}

if(($_SESSION['role'] ?? '') !== 'admin'){
    header("Location: pemesanan.php");
    exit;
}

include_once 'includes/fungsi_haversine.php';

$pageTitle = $pageTitle ?? 'Admin Depot Olivia';
$adminActive = $adminActive ?? '';
$adminPageTitle = $adminPageTitle ?? $pageTitle;
$adminPageDesc = $adminPageDesc ?? 'Kelola data Depot Olivia.';
$depot = dataDepotOlivia();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div>
            <div class="admin-brand">
                <div class="admin-brand-icon">
                    <i class="fa-solid fa-droplet"></i>
                </div>
                <div>
                    <h2>Depot Olivia</h2>
                    <p>Panel Admin</p>
                </div>
            </div>

            <ul class="admin-menu">
                <li>
                    <a class="<?= $adminActive == 'dashboard' ? 'active' : ''; ?>" href="dashboard.php">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a class="<?= $adminActive == 'produk' ? 'active' : ''; ?>" href="produk.php">
                        <i class="fa-solid fa-box"></i>
                        <span>Produk</span>
                    </a>
                </li>

                <li>
                    <a class="<?= $adminActive == 'pesanan' ? 'active' : ''; ?>" href="pesanan_admin.php">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>Order List</span>
                    </a>
                </li>

                <li>
                    <a class="<?= $adminActive == 'testimoni' ? 'active' : ''; ?>" href="testimoni_admin.php">
                        <i class="fa-solid fa-star"></i>
                        <span>Testimoni</span>
                    </a>
                </li>

                <li>
                    <a class="<?= $adminActive == 'website' ? 'active' : ''; ?>" href="index.php">
                        <i class="fa-solid fa-globe"></i>
                        <span>Lihat Website</span>
                    </a>
                </li>

                <li>
                    <a href="logout.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="admin-sidebar-card">
            <strong><?= $depot['nama']; ?></strong><br>
            <?= $depot['alamat']; ?><br>
            Telp. <?= $depot['telepon']; ?>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1><?= $adminPageTitle; ?></h1>
                <p><?= $adminPageDesc; ?></p>
            </div>

            <div class="admin-user">
                <i class="fa-solid fa-circle-user"></i>
                <div>
                    <strong><?= $_SESSION['nama']; ?></strong><br>
                    <small>Administrator</small>
                </div>
            </div>
        </div>
