<?php $hideFooter = $hideFooter ?? false; ?>

<?php if(!$hideFooter){ ?>
<?php
include_once 'includes/fungsi_haversine.php';
$footerDepot = dataDepotOlivia();
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <h4 class="fw-bold">Depot Air Minum Olivia</h4>
                <p>Melayani air isi ulang cepat, higienis, dan terpercaya untuk kebutuhan keluarga, kantor, dan usaha.</p>
            </div>

            <div>
                <h6>Menu</h6>
                <a href="index.php">Beranda</a>
                <a href="tentang.php">Tentang Kami</a>
                <a href="produk_kami.php">Produk</a>
                <a href="pemesanan.php">Cara Pemesanan</a>
            </div>

            <div>
                <h6>Kontak</h6>
                <span><?= $footerDepot['telepon']; ?></span>
                <span><?= $footerDepot['plus_code']; ?></span>
                <span><?= $footerDepot['alamat']; ?></span>
            </div>

            <div>
                <h6>Sosial Media</h6>
                <span>WhatsApp Depot Olivia</span>
                <span>QRIS tersedia saat checkout</span>
            </div>
        </div>
    </div>
</footer>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
