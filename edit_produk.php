<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

$id = $_GET['id'] ?? 0;
$data = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(!$row){
    echo "<script>alert('Produk tidak ditemukan'); window.location='produk.php';</script>";
    exit;
}

$pageTitle = 'Edit Produk - Admin Depot Olivia';
$adminActive = 'produk';
$adminPageTitle = 'Edit Produk';
$adminPageDesc = 'Perbarui data produk yang tampil di halaman pembeli.';

include 'includes/admin_header.php';

$gambarProduk = 'uploads/' . $row['gambar'];
if(empty($row['gambar']) || !file_exists($gambarProduk)){
    $gambarProduk = 'assets/images/isi ulang.jpg';
}
?>

<div class="admin-panel" style="max-width:760px;">
    <form class="admin-form"
          action="proses_edit_produk.php"
          method="POST"
          enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        <input type="hidden" name="gambar_lama" value="<?= $row['gambar']; ?>">

        <div>
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" value="<?= $row['nama_produk']; ?>" required>
        </div>

        <div>
            <label>Harga Produk</label>
            <input type="number" name="harga" value="<?= $row['harga']; ?>" required>
        </div>

        <div>
            <label>Stok Produk</label>
            <input type="number" name="stok" value="<?= $row['stok']; ?>" required>
        </div>

        <div>
            <label>Gambar Saat Ini</label>
            <img src="<?= $gambarProduk; ?>" alt="<?= $row['nama_produk']; ?>" style="width:140px;height:140px;object-fit:cover;border-radius:8px;border:1px solid #e8eef8;">
        </div>

        <div>
            <label>Ganti Gambar</label>
            <input type="file" name="gambar">
        </div>

        <div class="admin-actions">
            <a href="produk.php" class="admin-btn admin-btn-soft">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>

            <button type="submit" class="admin-btn admin-btn-primary">
                <i class="fa-solid fa-floppy-disk"></i>
                Update Produk
            </button>
        </div>
    </form>
</div>

<?php include 'includes/admin_footer.php'; ?>
