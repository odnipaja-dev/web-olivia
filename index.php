<?php
include 'config/koneksi.php';
include 'includes/fungsi_testimoni.php';

$pageTitle = 'Depot Olivia';
$activePage = 'beranda';
$testimoniBeranda = databaseTerhubung() ? ambilTestimoniBeranda(3) : false;
include 'includes/public_header.php';
?>

<style>
    .public-navbar{
        background:rgba(255,255,255,.96);
        box-shadow:0 10px 30px rgba(8,35,72,.08);
    }

    .public-navbar .nav-link{
        color:#0b2142;
        font-weight:600;
    }

    .public-navbar .nav-link:hover,
    .public-navbar .nav-link.active{
        color:#0875e8;
        background:#eaf6ff;
    }

    .home-hero{
        position:relative;
        min-height:620px;
        overflow:hidden;
        display:flex;
        align-items:center;
        color:#fff;
        background:
            radial-gradient(circle at 80% 28%, rgba(155,225,255,.65), transparent 28%),
            linear-gradient(135deg,#0668bc 0%,#0e95db 52%,#8ed8f7 100%);
    }

    .home-hero::after{
        content:"";
        position:absolute;
        left:-6%;
        right:-6%;
        bottom:-78px;
        height:150px;
        background:#fff;
        border-radius:50% 50% 0 0 / 100% 100% 0 0;
        z-index:1;
    }

    .home-hero .container{
        position:relative;
        z-index:2;
    }

    .home-hero h1{
        font-size:clamp(2.8rem,5vw,5rem);
        line-height:1;
        font-weight:800;
        letter-spacing:0;
        margin-bottom:18px;
    }

    .home-hero h2{
        font-size:clamp(1.35rem,2.1vw,2rem);
        font-weight:500;
        margin-bottom:14px;
    }

    .home-hero p{
        max-width:560px;
        color:#e9f8ff;
        line-height:1.8;
    }

    .home-hero-actions{
        display:flex;
        gap:14px;
        flex-wrap:wrap;
        margin-top:28px;
    }

    .home-hero-actions .btn{
        border-radius:999px;
        padding:12px 28px;
        font-weight:700;
    }

    .home-hero-actions .btn-light{
        color:#0866b1;
        box-shadow:0 14px 28px rgba(0,0,0,.14);
    }

    .home-hero-actions .btn-outline-light:hover{
        color:#0866b1;
    }

    .home-feature-icons{
        display:flex;
        gap:24px;
        flex-wrap:wrap;
        margin-top:28px;
    }

    .home-feature-icon{
        width:118px;
        text-align:center;
        color:#fff;
        font-weight:700;
    }

    .home-feature-icon .icon-circle,
    .home-card-icon{
        width:58px;
        height:58px;
        margin:0 auto 10px;
        display:grid;
        place-items:center;
        border-radius:50%;
        color:#0b73c9;
        background:#fff;
        box-shadow:0 14px 28px rgba(0,0,0,.16);
        font-weight:800;
    }

    .home-hero-visual{
        position:relative;
        min-height:360px;
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .home-hero-visual img{
        position:relative;
        width:min(620px,100%);
        height:auto;
        aspect-ratio:1.92 / 1;
        object-fit:cover;
        border:8px solid rgba(255,255,255,.9);
        border-radius:18px;
        box-shadow:0 28px 60px rgba(4,45,87,.28);
        z-index:2;
    }

    .water-splash{
        position:absolute;
        right:8%;
        bottom:44px;
        width:76%;
        height:120px;
        border-radius:50%;
        background:radial-gradient(ellipse at center, rgba(255,255,255,.72), rgba(255,255,255,0) 68%);
        transform:rotate(-6deg);
        z-index:1;
    }

    .home-section{
        padding:74px 0;
        background:#fff;
    }

    .home-section-title{
        text-align:center;
        font-weight:800;
        color:#071d3d;
        margin-bottom:34px;
    }

    .home-choice-card{
        height:100%;
        padding:28px 20px;
        border:1px solid #dce8f5;
        border-radius:14px;
        background:#fff;
        text-align:center;
        box-shadow:0 16px 34px rgba(8,35,72,.09);
        transition:.2s ease;
    }

    .home-choice-card:hover{
        transform:translateY(-6px);
        box-shadow:0 22px 44px rgba(8,35,72,.14);
    }

    .home-choice-card h5{
        margin-bottom:8px;
        color:#071d3d;
        font-weight:800;
    }

    .home-choice-card p{
        margin:0;
        color:#53667f;
        line-height:1.6;
        font-size:.92rem;
    }

    .home-delivery{
        overflow:hidden;
        background:linear-gradient(135deg,#0770c8,#078cdc);
        color:#fff;
    }

    .home-delivery-panel{
        min-height:310px;
        display:grid;
        grid-template-columns:1fr .95fr;
        align-items:center;
        gap:26px;
        position:relative;
    }

    .home-delivery h2{
        font-size:clamp(2rem,3vw,3rem);
        font-weight:800;
        margin-bottom:12px;
    }

    .home-delivery p{
        color:#e6f8ff;
        max-width:590px;
        line-height:1.8;
    }

    .home-truck{
        position:relative;
        height:250px;
    }

    .truck-box{
        position:absolute;
        right:26px;
        bottom:52px;
        width:250px;
        height:112px;
        border-radius:12px;
        background:linear-gradient(180deg,#fff,#eef7ff);
        box-shadow:0 24px 38px rgba(0,0,0,.2);
    }

    .truck-box::after{
        content:"Olivia";
        position:absolute;
        right:30px;
        top:36px;
        color:#0875e8;
        font-size:28px;
        font-weight:800;
    }

    .truck-cabin{
        position:absolute;
        right:250px;
        bottom:52px;
        width:132px;
        height:104px;
        border-radius:18px 22px 8px 8px;
        background:linear-gradient(180deg,#fff,#e7f1fb);
        box-shadow:0 24px 38px rgba(0,0,0,.18);
    }

    .truck-cabin::before{
        content:"";
        position:absolute;
        left:22px;
        top:18px;
        width:60px;
        height:38px;
        border-radius:8px;
        background:#bde7ff;
    }

    .truck-wheel,
    .truck-wheel.second{
        position:absolute;
        bottom:30px;
        width:48px;
        height:48px;
        border-radius:50%;
        background:#1f2937;
        box-shadow:inset 0 0 0 12px #6b7280;
    }

    .truck-wheel{
        right:278px;
    }

    .truck-wheel.second{
        right:70px;
    }

    .home-delivery .btn{
        border-radius:999px;
        padding:12px 28px;
        color:#0866b1;
        font-weight:800;
    }

    .home-testimonial{
        background:#fbfdff;
    }

    .testimonial-home-card{
        height:100%;
        padding:24px;
        border:1px solid #dce8f5;
        border-radius:14px;
        background:#fff;
        box-shadow:0 16px 34px rgba(8,35,72,.08);
    }

    .testimonial-stars{
        color:#f5b301;
        font-size:1.1rem;
        letter-spacing:0;
        margin-bottom:10px;
    }

    .testimonial-profile{
        display:flex;
        align-items:center;
        gap:12px;
        margin-top:18px;
    }

    .testimonial-avatar{
        width:44px;
        height:44px;
        display:grid;
        place-items:center;
        border-radius:50%;
        color:#fff;
        background:linear-gradient(135deg,#0875e8,#25b99a);
        font-weight:800;
    }

    .home-empty-testimonial{
        padding:34px;
        border:1px dashed #b9d8f8;
        border-radius:14px;
        background:#fff;
        color:#53667f;
        text-align:center;
    }

    @media (max-width:991px){
        .home-hero{
            padding:74px 0 92px;
        }

        .home-hero-visual{
            min-height:260px;
            margin-top:28px;
        }

        .home-hero-visual img{
            width:100%;
        }

        .home-delivery-panel{
            grid-template-columns:1fr;
            padding:42px 0;
        }

        .home-truck{
            height:230px;
        }
    }

    @media (max-width:576px){
        .home-hero{
            min-height:auto;
            padding:54px 0 86px;
        }

        .home-feature-icons{
            display:grid;
            grid-template-columns:1fr;
            gap:14px;
        }

        .home-feature-icon{
            width:100%;
            display:flex;
            align-items:center;
            gap:12px;
            text-align:left;
            padding:12px 14px;
            border-radius:16px;
            background:rgba(255,255,255,.14);
        }

        .home-feature-icon .icon-circle{
            margin:0;
            flex:0 0 48px;
            width:48px;
            height:48px;
        }

        .home-hero-actions .btn{
            width:100%;
        }

        .home-section{
            padding:54px 0;
        }

        .truck-box{
            right:0;
            width:210px;
        }

        .truck-cabin{
            right:204px;
            width:116px;
        }

        .truck-wheel{
            right:232px;
        }

        .truck-wheel.second{
            right:42px;
        }
    }
</style>

<section class="home-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1>Depot Air Olivia</h1>
                <h2>Air Murni, Sehat untuk Keluarga</h2>

                <p>
                    Menyediakan air berkualitas tinggi, higienis, dan segar untuk kebutuhan rumah, kantor, serta usaha Anda.
                </p>

                <div class="home-feature-icons">
                    <div class="home-feature-icon">
                        <div class="icon-circle">100</div>
                        <span>Air Murni<br>100%</span>
                    </div>
                    <div class="home-feature-icon">
                        <div class="icon-circle">OK</div>
                        <span>Higienis &amp;<br>Terjamin</span>
                    </div>
                    <div class="home-feature-icon">
                        <div class="icon-circle">GO</div>
                        <span>Antar Cepat &amp;<br>Tepat</span>
                    </div>
                </div>

                <div class="home-hero-actions">
                    <a href="pemesanan.php" class="btn btn-light btn-lg">
                        Pesan Sekarang
                    </a>
                    <a href="produk_kami.php" class="btn btn-outline-light btn-lg">
                        Lihat Produk
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="home-hero-visual">
                    <div class="water-splash"></div>
                    <img src="assets/images/banner-olivia.jpeg" alt="Depot Air Minum Isi Ulang Olivia">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-section">
    <div class="container">
        <h2 class="home-section-title">Kenapa Memilih Depot Air Olivia?</h2>

        <div class="row g-4 text-center">
            <div class="col-lg-3 col-md-6">
                <div class="home-choice-card">
                    <div class="home-card-icon">OK</div>
                    <h5>Kualitas Terjamin</h5>
                    <p>Menyediakan air berkualitas tinggi, higienis, dan segar.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="home-choice-card">
                    <div class="home-card-icon">Rp</div>
                    <h5>Harga Terjangkau</h5>
                    <p>Harga ramah pelanggan untuk kebutuhan harian.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="home-choice-card">
                    <div class="home-card-icon">GO</div>
                    <h5>Layanan Antar</h5>
                    <p>Pesanan dapat diantar ke lokasi pelanggan.</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="home-choice-card">
                    <div class="home-card-icon">CS</div>
                    <h5>Pelayanan Ramah</h5>
                    <p>Pelayanan responsif untuk kebutuhan pesanan Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-delivery">
    <div class="container">
        <div class="home-delivery-panel">
            <div>
                <h2>Siap Antar ke Lokasi Anda!</h2>
                <p>Menyediakan air berkualitas tinggi, higienis, dan segar untuk kebutuhan Anda. Pesan dari rumah dan lanjutkan ke pemilihan lokasi.</p>
                <a href="pemesanan.php" class="btn btn-light">Pesan Sekarang</a>
            </div>

            <div class="home-truck" aria-hidden="true">
                <div class="truck-cabin"></div>
                <div class="truck-box"></div>
                <div class="truck-wheel"></div>
                <div class="truck-wheel second"></div>
            </div>
        </div>
    </div>
</section>

<section class="home-section home-testimonial" id="testimoni">
    <div class="container">
        <h2 class="home-section-title text-start">Testimoni Pelanggan</h2>

        <div class="row g-4">
            <?php if(!$testimoniBeranda || mysqli_num_rows($testimoniBeranda) == 0){ ?>
                <div class="col-12">
                    <div class="home-empty-testimonial">
                        Belum ada testimoni yang disetujui admin.
                    </div>
                </div>
            <?php }else{ ?>
                <?php while($review = mysqli_fetch_assoc($testimoniBeranda)){ ?>
                    <?php
                    $namaReview = $review['customer_name'];
                    $inisial = strtoupper(substr($namaReview, 0, 1));
                    $komentar = strlen($review['review_text']) > 130 ? substr($review['review_text'], 0, 130) . '...' : $review['review_text'];
                    ?>
                    <div class="col-md-4">
                        <div class="testimonial-home-card">
                            <div class="testimonial-stars">
                                <?= str_repeat('&#9733;', (int) $review['rating']); ?>
                            </div>
                            <p><?= htmlspecialchars($komentar); ?></p>
                            <div class="testimonial-profile">
                                <div class="testimonial-avatar"><?= htmlspecialchars($inisial); ?></div>
                                <div>
                                    <strong><?= htmlspecialchars($namaReview); ?></strong>
                                    <span class="text-secondary"><?= date('d M Y', strtotime($review['created_at'])); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</section>

<?php include 'includes/public_footer.php'; ?>
