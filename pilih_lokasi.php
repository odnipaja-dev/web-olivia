<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'includes/fungsi_haversine.php';

if(!isset($_SESSION['keranjang_customer']) || count($_SESSION['keranjang_customer']) == 0){
    header("Location: pemesanan.php");
    exit;
}

$pageTitle = 'Pilih Lokasi - Depot Olivia';
$activePage = 'pemesanan';
$depot = dataDepotOlivia();

if(isset($_POST['lanjut_checkout'])){
    $_SESSION['data_pengiriman'] = [
        'nama_pelanggan' => $_POST['nama_pelanggan'],
        'no_hp' => $_POST['no_hp'],
        'alamat' => $_POST['alamat'],
        'latitude' => $_POST['latitude'],
        'longitude' => $_POST['longitude']
    ];

    header("Location: checkout.php");
    exit;
}

include 'includes/public_header.php';
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<section class="page-hero">
    <div class="container text-center">
        <div class="section-kicker">Lokasi Pengiriman</div>
        <h1 class="section-title">Pilih Titik Lokasi Anda</h1>
        <p class="section-desc mx-auto">
            Koordinat lokasi pelanggan akan dipakai untuk menghitung jarak pengiriman menggunakan Algoritma Haversine.
        </p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="step-list">
            <div class="step-item"><span class="step-number">1</span> Produk</div>
            <div class="step-item active"><span class="step-number">2</span> Lokasi</div>
            <div class="step-item"><span class="step-number">3</span> Checkout</div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="map-box">
                    <div id="map"></div>
                </div>
                <p class="text-secondary mt-3 mb-0">
                    Titik depot: <?= $depot['alamat']; ?>. Klik peta untuk menentukan titik lokasi pelanggan, atau isi latitude dan longitude secara manual.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="order-panel">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Pelanggan</label>
                            <input type="text"
                                   name="nama_pelanggan"
                                   class="form-control"
                                   value="<?= $_SESSION['nama'] ?? ''; ?>"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Latitude</label>
                                <input type="text" id="latitude" name="latitude" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Longitude</label>
                                <input type="text" id="longitude" name="longitude" class="form-control" required>
                            </div>
                        </div>

                        <button type="button" onclick="gunakanLokasiSaya()" class="btn btn-outline-primary w-100 mt-3">
                            Gunakan Lokasi Saya
                        </button>

                        <button type="submit" name="lanjut_checkout" class="btn btn-primary btn-lg w-100 mt-3">
                            Lanjut Checkout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const depotLat = <?= $depot['latitude']; ?>;
    const depotLng = <?= $depot['longitude']; ?>;
    const map = L.map('map').setView([depotLat, depotLng], 13);
    let markerPelanggan = null;

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);

    L.marker([depotLat, depotLng]).addTo(map).bindPopup('<?= $depot['nama']; ?><br><?= $depot['alamat']; ?>');

    function setLokasi(lat, lng){
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);

        if(markerPelanggan){
            markerPelanggan.setLatLng([lat, lng]);
        }else{
            markerPelanggan = L.marker([lat, lng]).addTo(map).bindPopup('Lokasi Anda');
        }
    }

    map.on('click', function(e){
        setLokasi(e.latlng.lat, e.latlng.lng);
    });

    function gunakanLokasiSaya(){
        if(!navigator.geolocation){
            alert('Browser tidak mendukung geolocation');
            return;
        }

        navigator.geolocation.getCurrentPosition(function(pos){
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            map.setView([lat, lng], 16);
            setLokasi(lat, lng);
        }, function(){
            alert('Lokasi tidak bisa diambil. Silakan klik titik pada peta.');
        });
    }
</script>

<?php include 'includes/public_footer.php'; ?>
