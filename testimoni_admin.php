<?php
include 'config/koneksi.php';
include 'includes/fungsi_testimoni.php';

$pageTitle = 'Testimoni - Admin Depot Olivia';
$adminActive = 'testimoni';
$adminPageTitle = 'Moderasi Testimoni';
$adminPageDesc = 'Pilih ulasan pelanggan yang boleh tampil di beranda.';

$testimoni = false;
if(databaseTerhubung()){
    pastikanTabelTestimoni();
    $testimoni = mysqli_query($conn, "SELECT t.*, p.kode_pesanan
        FROM testimoni t
        LEFT JOIN pesanan p ON p.id = t.order_id
        ORDER BY t.created_at DESC");
}

include 'includes/admin_header.php';
?>

<div class="admin-panel">
    <div class="admin-panel-head">
        <div>
            <h2>Data Testimoni</h2>
            <p>Review baru masuk sebagai pending. Ubah ke approved agar tampil di beranda.</p>
        </div>
    </div>

    <?php if(isset($_GET['updated'])){ ?>
        <div class="admin-alert">Status testimoni berhasil diperbarui.</div>
    <?php } ?>

    <?php if(!$testimoni){ ?>
        <?php tampilkanPesanDatabase(); ?>
    <?php }elseif(mysqli_num_rows($testimoni) == 0){ ?>
        <div class="admin-alert">Belum ada testimoni pelanggan.</div>
    <?php }else{ ?>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Pelanggan</th>
                        <th>Rating</th>
                        <th>Komentar</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($testimoni)){ ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['kode_pesanan'] ?? '-'); ?></strong></td>
                            <td><?= htmlspecialchars($row['customer_name']); ?></td>
                            <td><?= str_repeat('★', (int) $row['rating']); ?></td>
                            <td style="min-width:260px;"><?= htmlspecialchars($row['review_text']); ?></td>
                            <td><?= date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                            <td><span class="status-pill status-diproses"><?= htmlspecialchars($row['status_review']); ?></span></td>
                            <td>
                                <form method="POST" action="proses_update_testimoni.php" class="status-form">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <select name="status_review" class="admin-status-select">
                                        <option value="pending" <?= $row['status_review'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="approved" <?= $row['status_review'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                        <option value="hidden" <?= $row['status_review'] == 'hidden' ? 'selected' : ''; ?>>Hidden</option>
                                    </select>
                                    <label style="display:flex;align-items:center;gap:6px;font-weight:700;">
                                        <input type="checkbox" name="is_featured" value="1" <?= $row['is_featured'] ? 'checked' : ''; ?>>
                                        Featured
                                    </label>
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
