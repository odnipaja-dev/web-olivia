<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$pageTitle = $pageTitle ?? 'Depot Olivia';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/public.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg public-navbar py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">
            <span class="brand-mark">O</span>
            Depot Olivia
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'beranda' ? 'active' : ''; ?>" href="index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'tentang' ? 'active' : ''; ?>" href="tentang.php">Tentang Kami</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'produk' ? 'active' : ''; ?>" href="produk_kami.php">Produk</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'pemesanan' ? 'active' : ''; ?>" href="pemesanan.php">Cara Pemesanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#testimoni">Testimoni</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'kontak' ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePage == 'riwayat' ? 'active' : ''; ?>" href="riwayat_pesanan.php">Riwayat</a>
                </li>
            </ul>

            <?php if(isset($_SESSION['nama'])){ ?>
                <a href="logout.php" class="btn btn-primary px-4">Logout</a>
            <?php }else{ ?>
                <a href="login.php" class="btn btn-primary px-4">Login</a>
            <?php } ?>
        </div>
    </div>
</nav>
