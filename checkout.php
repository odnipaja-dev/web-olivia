<?php
include 'config/koneksi.php';
include 'includes/fungsi_haversine.php';
include 'includes/notifikasi_telegram.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['keranjang_customer']) || !isset($_SESSION['data_pengiriman'])){
    header("Location: pemesanan.php");
    exit;
}

$pageTitle = 'Checkout - Depot Olivia';
$activePage = 'pemesanan';

$depot = dataDepotOlivia();
$latDepot = $depot['latitude'];
$lngDepot = $depot['longitude'];
$pengiriman = $_SESSION['data_pengiriman'];
$keranjang = $_SESSION['keranjang_customer'];

$subtotal = 0;
foreach($keranjang as $item){
    $subtotal += $item['subtotal'];
}

$jarak = hitungJarakHaversine($latDepot, $lngDepot, (float) $pengiriman['latitude'], (float) $pengiriman['longitude']);
$jarak = round($jarak, 2);
$total = $subtotal;

if(isset($_POST['buat_pesanan'])){
    if(!databaseTerhubung()){
        $errorCheckout = "Database belum terhubung. Pesanan belum dapat disimpan.";
    }else{
    $kodePesanan = 'INV-' . date('YmdHis');
    $userId = $_SESSION['user_id'] ?? null;
    $metodePembayaran = $_POST['metode_pembayaran'] ?? 'QRIS Dinamis';

    $stmt = mysqli_prepare($conn, "INSERT INTO pesanan
        (kode_pesanan, user_id, nama_pelanggan, no_hp, alamat, latitude, longitude, jarak_km, subtotal, total, metode_pembayaran)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

   mysqli_stmt_bind_param(
    $stmt,
    "sisssdddiis",
    $kodePesanan,
    $userId,
    $pengiriman['nama_pelanggan'],
    $pengiriman['no_hp'],
    $pengiriman['alamat'],
    $pengiriman['latitude'],
    $pengiriman['longitude'],
    $jarak,
    $subtotal,
    $total,
    $metodePembayaran
);

    mysqli_stmt_execute($stmt);
    $pesananId = mysqli_insert_id($conn);

    foreach($keranjang as $item){
        $stmtDetail = mysqli_prepare($conn, "INSERT INTO detail_pesanan
            (pesanan_id, produk_id, nama_produk, harga, qty, subtotal)
            VALUES (?, ?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param(
            $stmtDetail,
            "iisiii",
            $pesananId,
            $item['id'],
            $item['nama_produk'],
            $item['harga'],
            $item['qty'],
            $item['subtotal']
        );

        mysqli_stmt_execute($stmtDetail);
    }

    $listProdukTelegram = "";
    foreach($keranjang as $item){
        $listProdukTelegram .= "- " . htmlspecialchars($item['nama_produk']) . " × " . $item['qty'] . " = " . formatRupiah($item['subtotal']) . "\n";
    }

    $catatanTelegram = "";
    if(!empty($pengiriman['catatan'])){
        $catatanTelegram = "\n📝 <b>Catatan:</b>\n" . htmlspecialchars($pengiriman['catatan']) . "\n";
    }

    $pesanTelegram = "📦 <b>PESANAN BARU MASUK</b>\n\n"
        . "🧾 <b>ID Pesanan:</b> #" . htmlspecialchars($kodePesanan) . "\n"
        . "👤 <b>Nama Pelanggan:</b> " . htmlspecialchars($pengiriman['nama_pelanggan']) . "\n"
        . "📞 <b>No HP:</b> " . htmlspecialchars($pengiriman['no_hp']) . "\n\n"
        . "📍 <b>Alamat Pengantaran:</b>\n"
        . htmlspecialchars($pengiriman['alamat']) . "\n\n"
        . "🛒 <b>Detail Pesanan:</b>\n"
        . $listProdukTelegram . "\n"
        . "💰 <b>Total Pembayaran:</b>\n"
        . formatRupiah($total) . "\n\n"
        . "💳 <b>Status Pembayaran:</b>\n"
        . "Belum Bayar\n\n"
        . "🚚 <b>Status Pesanan:</b>\n"
        . "Menunggu Diproses\n\n"
        . "🕒 <b>Waktu Order:</b>\n"
        . date('d-m-Y H:i:s')
        . $catatanTelegram;
    kirimNotifikasiTelegram($pesanTelegram);

    unset($_SESSION['keranjang_customer']);
    unset($_SESSION['data_pengiriman']);
    $_SESSION['pesanan_terakhir'] = $pesananId;

    header("Location: riwayat_pesanan.php?berhasil=1");
    exit;
    }
}

include 'includes/public_header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <div class="section-kicker">Checkout</div>
        <h1 class="section-title">Hasil Perhitungan Jarak</h1>
        <p class="section-desc mx-auto">
            Jarak pengiriman dihitung dari koordinat Depot Olivia ke lokasi pelanggan dengan Algoritma Haversine.
        </p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php if(isset($errorCheckout)){ ?>
            <div class="alert alert-warning"><?= $errorCheckout; ?></div>
        <?php } ?>

        <div class="step-list">
            <div class="step-item"><span class="step-number">1</span> Produk</div>
            <div class="step-item"><span class="step-number">2</span> Lokasi</div>
            <div class="step-item active"><span class="step-number">3</span> Checkout</div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="order-panel">
                    <h4 class="fw-bold mb-4">Rincian Pesanan</h4>

                    <?php foreach($keranjang as $item){ ?>
                        <div class="summary-row">
                            <div>
                                <strong><?= $item['nama_produk']; ?></strong>
                                <div class="text-secondary"><?= $item['qty']; ?> x <?= formatRupiah($item['harga']); ?></div>
                            </div>
                            <strong><?= formatRupiah($item['subtotal']); ?></strong>
                        </div>
                    <?php } ?>

                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <strong><?= formatRupiah($subtotal); ?></strong>
                    </div>

                    <div class="summary-row fs-5">
                        <span>Total Bayar</span>
                        <strong class="price"><?= formatRupiah($total); ?></strong>
                    </div>

                    <div class="mt-4">
                        <h5 class="fw-bold mb-3">Metode Pembayaran</h5>
                        <label class="payment-card">
                            <input type="radio" class="payment-radio" form="formCheckout" name="metode_pembayaran" value="QRIS Dinamis" checked>
                            <div>
                                <strong>QRIS Dinamis</strong>
                                <div class="text-secondary">Scan kode QRIS, lalu bayar sesuai nominal total pesanan.</div>
                            </div>
                        </label>

                        <div class="qris-box">
                            <button type="button" class="qris-click" data-bs-toggle="modal" data-bs-target="#modalQris">
                                <img src="assets/images/qris-isi-ulang.jpeg" class="qris-code" alt="QRIS Isi Ulang Olivia">
                            </button>
                            <strong>QRIS Depot Olivia</strong>
                            <div class="qris-amount"><?= formatRupiah($total); ?></div>
                            <p class="text-secondary mb-0">Klik QRIS untuk memperbesar dan pastikan nominal pembayaran sama dengan total pesanan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="order-panel">
                    <h4 class="fw-bold mb-4">Jarak Pengiriman</h4>

                    <div class="text-center py-4">
                        <p class="text-secondary mb-2">Jarak Depot ke Lokasi Anda</p>
                        <h1 class="price"><?= $jarak; ?> KM</h1>
                        <p class="text-secondary mb-0">Perhitungan dengan Algoritma Haversine</p>
                    </div>

                    <div class="summary-row">
                        <span>Alamat Depot</span>
                        <strong class="text-end"><?= $depot['alamat']; ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Nama</span>
                        <strong><?= $pengiriman['nama_pelanggan']; ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>No. HP</span>
                        <strong><?= $pengiriman['no_hp']; ?></strong>
                    </div>

                    <div class="summary-row">
                        <span>Alamat</span>
                        <strong class="text-end"><?= $pengiriman['alamat']; ?></strong>
                    </div>

                    <form method="POST" class="mt-4" id="formCheckout">
                        <button type="submit" name="buat_pesanan" class="btn btn-primary btn-lg w-100">
                            Buat Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalQris" tabindex="-1" aria-labelledby="modalQrisLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalQrisLabel">QRIS Depot Olivia</h5>
                    <p class="text-secondary mb-0">Total pembayaran: <strong><?= formatRupiah($total); ?></strong></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <img src="assets/images/qris-isi-ulang.jpeg" class="qris-modal-image" alt="QRIS Isi Ulang Olivia">
            </div>
        </div>
    </div>
</div>

<?php include 'includes/public_footer.php'; ?>
