<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = 'Tambah Produk - Admin Depot Olivia';
$adminActive = 'produk';
$adminPageTitle = 'Tambah Produk';
$adminPageDesc = 'Tambahkan produk baru untuk ditampilkan pada halaman pembeli.';

include 'includes/admin_header.php';
?>

<div class="admin-panel" style="max-width:760px;">
    <form class="admin-form"
          action="proses_tambah_produk.php"
          method="POST"
          enctype="multipart/form-data">

        <div>
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" placeholder="Masukkan nama produk" required>
        </div>

        <div>
            <label>Harga Produk</label>
            <input type="number" name="harga" placeholder="Masukkan harga produk" required>
        </div>

        <div>
            <label>Stok Produk</label>
            <input type="number" name="stok" placeholder="Masukkan jumlah stok" required>
        </div>

        <div>
            <label>Upload Gambar</label>
            <input type="file" name="gambar" required>
        </div>

        <div class="admin-actions">
            <a href="produk.php" class="admin-btn admin-btn-soft">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

            <button type="submit" class="admin-btn admin-btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Produk
            </button>
        </div>
    </form>
</div>

<?php include 'includes/admin_footer.php'; ?>
