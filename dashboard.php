<?php
include 'config/koneksi.php';
include 'includes/fungsi_haversine.php';

$pageTitle = 'Dashboard Admin - Depot Olivia';
$adminActive = 'dashboard';
$adminPageTitle = 'Dashboard Monitoring';
$adminPageDesc = 'Smart Water Ordering System';

$totalProduk = 0;
$totalPelanggan = 0;
$totalPesanan = 0;
$pendapatan = 0;
$stokAir = 0;
$pesananTerbaru = false;

if(databaseTerhubung()){
    $totalProduk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk"))['total'] ?? 0;
    $totalPelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='pelanggan'"))['total'] ?? 0;
    $totalPesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pesanan"))['total'] ?? 0;
    $pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) AS total FROM pesanan WHERE status != 'Dibatalkan'"))['total'] ?? 0;
    $stokAir = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(stok),0) AS total FROM produk"))['total'] ?? 0;
    $pesananTerbaru = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC LIMIT 8");
}

include 'includes/admin_header.php';
?>

<section class="admin-hero">
    <div>
        <div class="admin-clock"><?= date('H:i'); ?> WIB, <?= date('d M Y'); ?></div>
        <h1>Dashboard Monitoring: Smart Water Ordering System</h1>
        <p>Micro-business, Cileungsi, West Java</p>
    </div>
    <div class="admin-hero-user">
        Admin: <?= $_SESSION['nama']; ?>
        <i class="fa-solid fa-circle-user"></i>
    </div>
</section>

<div class="monitor-grid">
    <div class="monitor-card teal">
        <div class="monitor-icon"><i class="fa-solid fa-cart-shopping"></i></div>
        <span>Pesanan Hari Ini</span>
        <strong><?= $totalPesanan; ?></strong>
        <div class="mini-chart"></div>
    </div>

    <div class="monitor-card green">
        <div class="monitor-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
        <span>Total Pendapatan</span>
        <strong>Rp <?= number_format($pendapatan, 0, ',', '.'); ?></strong>
        <div class="mini-line"></div>
    </div>

    <div class="monitor-card blue">
        <div class="monitor-icon"><i class="fa-solid fa-bottle-water"></i></div>
        <span>Stok Barang</span>
        <strong><?= $stokAir; ?> / 200</strong>
        <div class="stock-circle">78%</div>
    </div>

    <div class="monitor-card orange">
        <div class="monitor-icon"><i class="fa-solid fa-bell"></i></div>
        <span>Notifikasi Pesanan</span>
        <strong><?= $totalPesanan; ?> Baru</strong>
        <small>Status stok dan pengiriman dapat dipantau dari dashboard.</small>
    </div>
</div>

<div class="dashboard-layout">
    <div class="admin-panel">
        <div class="admin-panel-head">
            <div>
                <h2>Pesanan Terbaru</h2>
                <p>Update status pesanan langsung dari tabel monitoring.</p>
            </div>
            <a href="pesanan_admin.php" class="admin-btn admin-btn-primary">Lihat Semua</a>
        </div>

        <?php if(!$pesananTerbaru){ ?>
            <?php tampilkanPesanDatabase(); ?>
        <?php }elseif(mysqli_num_rows($pesananTerbaru) == 0){ ?>
            <div class="admin-alert">Belum ada pesanan pelanggan.</div>
        <?php }else{ ?>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Alamat Pengiriman</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($pesananTerbaru)){ ?>
                            <?php $statusClass = 'status-' . strtolower($row['status']); ?>
                            <tr>
                                <td><strong><?= $row['kode_pesanan']; ?></strong></td>
                                <td><?= $row['nama_pelanggan']; ?></td>
                                <td><?= $row['alamat']; ?></td>
                                <td><?= $row['metode_pembayaran']; ?></td>
                                <td><span class="status-pill <?= $statusClass; ?>"><?= $row['status']; ?></span></td>
                                <td>
                                    <form method="POST" action="proses_update_status.php" class="status-form">
                                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                        <select name="status" class="admin-status-select">
                                            <option value="Diproses" <?= $row['status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                            <option value="Diantar" <?= $row['status'] == 'Diantar' ? 'selected' : ''; ?>>Diantar</option>
                                            <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                            <option value="Dibatalkan" <?= $row['status'] == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                                        </select>
                                        <button type="submit" class="admin-btn admin-btn-warning">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>

    <div class="admin-panel notification-panel">
        <h2>Log Notifikasi</h2>
        <div class="notification-item">
            <span></span>
            <div>
                <strong>Order masuk</strong>
                <p><?= $totalPesanan; ?> total pesanan tercatat</p>
            </div>
        </div>
        <div class="notification-item">
            <span></span>
            <div>
                <strong>Produk aktif</strong>
                <p><?= $totalProduk; ?> produk tersedia di katalog</p>
            </div>
        </div>
        <div class="notification-item">
            <span></span>
            <div>
                <strong>Pelanggan</strong>
                <p><?= $totalPelanggan; ?> akun pelanggan terdaftar</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
