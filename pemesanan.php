<?php
include 'config/koneksi.php';

$pageTitle = 'Pemesanan - Depot Olivia';
$activePage = 'pemesanan';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(isset($_POST['lanjut_lokasi']) && databaseTerhubung()){
    $keranjang = [];

    if(isset($_POST['qty'])){
        foreach($_POST['qty'] as $idProduk => $qty){
            $idProduk = (int) $idProduk;
            $qty = (int) $qty;

            if($qty > 0){
                $produk = mysqli_query($conn, "SELECT * FROM produk WHERE id='$idProduk'");
                $row = mysqli_fetch_assoc($produk);

                if($row){
                    $keranjang[] = [
                        'id' => $row['id'],
                        'nama_produk' => $row['nama_produk'],
                        'harga' => $row['harga'],
                        'gambar' => $row['gambar'],
                        'qty' => $qty,
                        'subtotal' => $row['harga'] * $qty
                    ];
                }
            }
        }
    }

    if(count($keranjang) > 0){
        $_SESSION['keranjang_customer'] = $keranjang;
        header("Location: pilih_lokasi.php");
        exit;
    }

    echo "<script>alert('Pilih minimal 1 produk terlebih dahulu');</script>";
}

$produk = databaseTerhubung() ? mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC") : false;

include 'includes/public_header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <div class="section-kicker">Pemesanan</div>
        <h1 class="section-title">Pilih Produk Air Isi Ulang</h1>
        <p class="section-desc mx-auto">
            Tentukan produk dan jumlah pesanan, lalu lanjutkan ke pemilihan lokasi pengiriman.
        </p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="step-list">
            <div class="step-item active"><span class="step-number">1</span> Produk</div>
            <div class="step-item"><span class="step-number">2</span> Lokasi</div>
            <div class="step-item"><span class="step-number">3</span> Checkout</div>
        </div>

        <form method="POST">
            <div class="row g-4">
                <?php if(!$produk){ ?>
                    <div class="col-12">
                        <?php tampilkanPesanDatabase(); ?>
                    </div>
                <?php }elseif(mysqli_num_rows($produk) == 0){ ?>
                    <div class="col-12">
                        <div class="order-panel text-center">
                            <h5 class="fw-bold">Produk belum tersedia</h5>
                            <p class="text-secondary mb-0">Silakan tambahkan produk terlebih dahulu dari halaman produk.</p>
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

                    <div class="col-lg-4 col-md-6">
                        <div class="card product-card h-100">
                            <div class="product-img-wrap">
                                <img src="<?= $gambarProduk; ?>" class="product-img" alt="<?= $row['nama_produk']; ?>">
                            </div>

                            <div class="card-body d-flex flex-column">
                                <h4 class="fw-bold fs-5"><?= $row['nama_produk']; ?></h4>
                                <p class="text-secondary">Stok tersedia: <?= $row['stok']; ?></p>
                                <h5 class="price mb-3">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></h5>

                                <label class="form-label fw-semibold">Jumlah</label>
                                <input type="number"
                                       name="qty[<?= $row['id']; ?>]"
                                       value="0"
                                       min="0"
                                       max="<?= $row['stok']; ?>"
                                       class="form-control qty-input">
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <?php if($produk){ ?>
            <div class="text-end mt-4">
                <button type="submit" name="lanjut_lokasi" class="btn btn-primary btn-lg px-5">
                    Lanjut Pilih Lokasi
                </button>
            </div>
            <?php } ?>
        </form>
    </div>
</section>

<?php include 'includes/public_footer.php'; ?>
