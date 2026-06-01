<?php
include 'includes/fungsi_haversine.php';

$pageTitle = 'Kontak - Depot Olivia';
$activePage = 'kontak';
$depot = dataDepotOlivia();
include 'includes/public_header.php';
?>

<section class="page-hero contact-page-hero">
    <div class="container text-center">
        <div class="section-kicker">Kontak</div>
        <h1 class="section-title">Hubungi Depot Olivia</h1>
        <p class="section-desc mx-auto">
            Siap melayani pertanyaan produk, pemesanan galon, dan kebutuhan LPG.
        </p>
    </div>
</section>

<section class="section-pad contact-section">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <h2 class="section-title">Informasi Kontak</h2>
                <p class="section-desc">
                    Kirim pesan melalui form atau datang langsung ke depot untuk menanyakan stok dan harga produk.
                </p>

                <div class="contact-card contact-info-card mt-4">
                    <div class="contact-item">
                        <div class="feature-icon">AD</div>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat</h6>
                            <p class="text-secondary mb-0"><?= $depot['alamat']; ?></p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="feature-icon">WA</div>
                        <div>
                            <h6 class="fw-bold mb-1">Telepon</h6>
                            <p class="text-secondary mb-0"><?= $depot['telepon']; ?></p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="feature-icon">JM</div>
                        <div>
                            <h6 class="fw-bold mb-1">Jam Buka</h6>
                            <p class="text-secondary mb-0">Senin - Minggu, 08.00 - 21.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-card contact-form-card">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text" class="form-control" placeholder="Nama Anda">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nomor WhatsApp</label>
                                <input type="text" class="form-control" placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Produk</label>
                                <select class="form-select">
                                    <option>Air Galon Isi Ulang</option>
                                    <option>Galon Le Mineral</option>
                                    <option>Aqua Asli</option>
                                    <option>Gas LPG 3KG</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Pesan</label>
                                <textarea class="form-control" rows="3" placeholder="Tulis kebutuhan pesanan Anda"></textarea>
                            </div>

                            <div class="col-12">
                                <button type="button" class="btn btn-primary btn-lg px-4">
                                    Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$hideFooter = true;
include 'includes/public_footer.php';
?>
