<?php
include 'config/koneksi.php';
include 'includes/fungsi_haversine.php';

$pageTitle = 'Order List - Admin Depot Olivia';
$adminActive = 'pesanan';
$adminPageTitle = 'Order List';
$adminPageDesc = 'Kelola status pesanan pelanggan dari Diproses, Diantar, Selesai, atau Dibatalkan.';

$pesanan = databaseTerhubung() ? mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC") : false;

include 'includes/admin_header.php';
?>

<div class="admin-panel">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px;">
        <div>
            <h2 style="margin:0;">Data Pesanan</h2>
            <p style="margin:6px 0 0;color:#667085;">Admin dapat memperbarui status pengiriman pesanan.</p>
        </div>
    </div>

    <?php if(isset($_GET['updated'])){ ?>
        <div class="admin-alert">Status pesanan berhasil diperbarui.</div>
    <?php } ?>

    <?php if(!$pesanan){ ?>
        <?php tampilkanPesanDatabase(); ?>
    <?php }elseif(mysqli_num_rows($pesanan) == 0){ ?>
        <div class="admin-alert">Belum ada pesanan pelanggan.</div>
    <?php }else{ ?>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Alamat</th>
                        <th>Jarak</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($pesanan)){ ?>
                        <?php $statusClass = 'status-' . strtolower($row['status']); ?>
                        <tr>
                            <td><strong><?= $row['kode_pesanan']; ?></strong></td>
                            <td>
                                <?= $row['nama_pelanggan']; ?><br>
                                <small><?= $row['no_hp']; ?></small>
                            </td>
                            <td style="min-width:220px;"><?= $row['alamat']; ?></td>
                            <td><?= $row['jarak_km']; ?> KM</td>
                            <td><strong><?= formatRupiah($row['total']); ?></strong></td>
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
                                    <button type="submit" class="admin-btn admin-btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
