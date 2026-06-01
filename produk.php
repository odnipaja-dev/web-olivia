<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

$pageTitle = 'Data Produk - Admin Depot Olivia';
$adminActive = 'produk';
$adminPageTitle = 'Data Produk';
$adminPageDesc = 'Kelola produk yang tampil di halaman pembeli dan alur pemesanan.';

$data = databaseTerhubung() ? mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC") : false;

include 'includes/admin_header.php';
?>

<div class="admin-panel">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px;">
        <div>
            <h2 style="margin:0;">Produk Depot</h2>
            <p style="margin:6px 0 0;color:#667085;">Tambah, edit, atau hapus produk untuk pelanggan.</p>
        </div>

        <a href="tambah_produk.php" class="admin-btn admin-btn-primary">
            <i class="fa-solid fa-plus"></i>
            Tambah Produk
        </a>
    </div>

    <?php if(!$data){ ?>
        <?php tampilkanPesanDatabase(); ?>
    <?php }elseif(mysqli_num_rows($data) == 0){ ?>
        <div class="admin-alert">
            Produk belum tersedia. Klik tombol tambah produk untuk mulai mengisi katalog.
        </div>
    <?php }else{ ?>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while($row = mysqli_fetch_assoc($data)){ ?>
                        <?php
                        $gambarProduk = 'uploads/' . $row['gambar'];
                        if(empty($row['gambar']) || !file_exists($gambarProduk)){
                            $gambarProduk = 'assets/images/isi ulang.jpg';
                        }
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><img src="<?= $gambarProduk; ?>" alt="<?= $row['nama_produk']; ?>"></td>
                            <td><strong><?= $row['nama_produk']; ?></strong></td>
                            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td><?= $row['stok']; ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-btn admin-btn-success" href="edit_produk.php?id=<?= $row['id']; ?>">
                                        <i class="fa-solid fa-pen"></i>
                                        Edit
                                    </a>

                                    <a class="admin-btn admin-btn-danger"
                                       href="hapus_produk.php?id=<?= $row['id']; ?>"
                                       onclick="return confirm('Hapus produk ini?')">
                                        <i class="fa-solid fa-trash"></i>
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
