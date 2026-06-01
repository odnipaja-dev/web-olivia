<?php
include 'config/koneksi.php';

$pageTitle = 'Produk - Depot Olivia';
$activePage = 'produk';
$produk = databaseTerhubung() ? mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC") : false;

include 'includes/public_header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <div class="section-kicker">Produk</div>
        <h1 class="section-title">Pilihan Kebutuhan Harian</h1>
        <p class="section-desc mx-auto">
            Produk di halaman ini diambil dari database. Untuk melakukan pemesanan, pelanggan dapat masuk ke halaman pemesanan.
        </p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <?php if(!$produk){ ?>
                <div class="col-12">
                    <?php tampilkanPesanDatabase(); ?>
                </div>
            <?php }elseif(mysqli_num_rows($produk) == 0){ ?>
                <div class="col-12">
                    <div class="order-panel text-center">
                        <h5 class="fw-bold">Produk belum tersedia</h5>
                        <p class="text-secondary mb-0">Silakan tambahkan produk terlebih dahulu.</p>
                    </div>
                </div>
            <?php } ?>

            <?php while($produk && $row = mysqli_fetch_assoc($produk)){ ?>
                <?php
                $gambarProduk = 'uploads/' . $row['gambar'];
                if(empty($row['gambar']) || !file_exists($gambarProduk)){
                    $gambarProduk = 'assets/images/isi ulang.jpg';
                }
                ?>

                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100">
                        <div class="product-img-wrap">
                            <img src="<?= $gambarProduk; ?>" class="product-img" alt="<?= $row['nama_produk']; ?>">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h4 class="fw-bold fs-5"><?= $row['nama_produk']; ?></h4>
                            <p class="text-secondary">Stok tersedia: <?= $row['stok']; ?></p>
                            <h5 class="price mb-3">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></h5>
                            <a href="pemesanan.php" class="btn btn-primary mt-auto">Pesan</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php include 'includes/public_footer.php'; ?>
