<?php
include 'config/koneksi.php';
include 'includes/fungsi_haversine.php';
include 'includes/fungsi_testimoni.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$pageTitle = 'Riwayat Pesanan - Depot Olivia';
$activePage = 'riwayat';

$where = "1=0";
if(isset($_SESSION['user_id'])){
    $userId = (int) $_SESSION['user_id'];
    $where = "user_id='$userId'";
}elseif(isset($_SESSION['pesanan_terakhir'])){
    $pesananId = (int) $_SESSION['pesanan_terakhir'];
    $where = "id='$pesananId'";
}

$pesanan = false;
if(databaseTerhubung()){
    pastikanTabelTestimoni();
    $pesanan = mysqli_query($conn, "SELECT * FROM pesanan WHERE $where ORDER BY id DESC");
}

include 'includes/public_header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <div class="section-kicker">Riwayat</div>
        <h1 class="section-title">Riwayat Pesanan</h1>
        <p class="section-desc mx-auto">
            Lihat pesanan, jarak pengiriman, total pembayaran, dan status pengiriman Anda.
        </p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <?php if(isset($_GET['berhasil'])){ ?>
            <div class="alert alert-success">
                Pesanan berhasil dibuat. Status pesanan Anda sekarang diproses.
            </div>
        <?php } ?>

        <?php if(isset($_GET['cancel'])){ ?>
            <div class="alert alert-warning">
                Pesanan berhasil dibatalkan.
            </div>
        <?php } ?>

        <?php if(isset($_GET['review'])){ ?>
            <div class="alert alert-success">
                Ulasan berhasil dikirim dan menunggu persetujuan admin.
            </div>
        <?php } ?>

        <?php if(isset($_GET['review_gagal'])){ ?>
            <div class="alert alert-warning">
                Ulasan belum dapat dikirim. Pastikan pesanan sudah selesai dan belum pernah diberi ulasan.
            </div>
        <?php } ?>

        <div class="order-panel">
            <?php if(!$pesanan){ ?>
                <?php tampilkanPesanDatabase(); ?>
            <?php }elseif(mysqli_num_rows($pesanan) == 0){ ?>
                <div class="text-center py-5">
                    <h5 class="fw-bold">Belum ada riwayat pesanan</h5>
                    <p class="text-secondary">Silakan lakukan pemesanan terlebih dahulu.</p>
                    <a href="pemesanan.php" class="btn btn-primary px-4">Pesan Sekarang</a>
                </div>
            <?php }else{ ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Jarak</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($pesanan)){ ?>
                                <tr>
                                    <td class="fw-bold"><?= $row['kode_pesanan']; ?></td>
                                    <td><?= date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                                    <td><?= $row['jarak_km']; ?> KM</td>
                                    <td class="fw-bold"><?= formatRupiah($row['total']); ?></td>
                                    <td><?= $row['metode_pembayaran']; ?></td>
                                    <td><span class="status-pill"><?= $row['status']; ?></span></td>
                                    <td>
                                        <?php if($row['status'] == 'Diproses'){ ?>
                                            <form method="POST" action="batalkan_pesanan.php" onsubmit="return confirm('Batalkan pesanan ini?')">
                                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                            </form>
                                        <?php }elseif($row['status'] == 'Selesai' && !pesananSudahDireview($row['id'])){ ?>
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalReview<?= $row['id']; ?>">
                                                Beri Ulasan
                                            </button>
                                        <?php }else{ ?>
                                            <span class="text-secondary">-</span>
                                        <?php } ?>
                                    </td>
                                </tr>

                                <?php if($row['status'] == 'Selesai' && !pesananSudahDireview($row['id'])){ ?>
                                    <tr>
                                        <td colspan="7" class="p-0 border-0">
                                            <div class="modal fade" id="modalReview<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form method="POST" action="proses_tambah_testimoni.php">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title fw-bold">Beri Ulasan Pesanan</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <input type="hidden" name="order_id" value="<?= $row['id']; ?>">

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">Rating</label>
                                                                    <select name="rating" class="form-select" required>
                                                                        <option value="5">5 Bintang</option>
                                                                        <option value="4">4 Bintang</option>
                                                                        <option value="3">3 Bintang</option>
                                                                        <option value="2">2 Bintang</option>
                                                                        <option value="1">1 Bintang</option>
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">Komentar</label>
                                                                    <textarea name="review_text" class="form-control" rows="4" maxlength="500" required placeholder="Tulis pengalaman Anda"></textarea>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php
$hideFooter = true;
include 'includes/public_footer.php';
?>
