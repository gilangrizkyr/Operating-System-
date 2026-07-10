<!doctype html>
<html class="no-js" lang="id">

<head>
    <meta charset="utf-8">
    
    <!--====== Title ======-->
    <title>Usahain - Operating System UMKM & POS Kasir Pintar Berbasis AI</title>
    
    <meta name="description" content="Usahain adalah Operating System UMKM Indonesia terlengkap. Dilengkapi POS Kasir, Manajemen Inventori Bahan Baku (BOM), Buku Keuangan Laba-Rugi, CRM Loyalitas Pelanggan, dan AI Business Co-Pilot.">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="<?= base_url('template/assets/images/favicon.png') ?>" type="image/png">
        
    <!--====== Animate CSS ======-->
    <link rel="stylesheet" href="<?= base_url('template/assets/css/animate.css') ?>">
        
    <!--====== lineicons CSS ======-->
    <link rel="stylesheet" href="<?= base_url('template/assets/css/lineicons.css') ?>">
        
    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="<?= base_url('template/assets/css/bootstrap.min.css') ?>">
    
    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="<?= base_url('template/assets/css/default.css') ?>">
    
    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="<?= base_url('template/assets/css/style.css') ?>">

    <!--====== FontAwesome CSS ======-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Google Fonts Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body, .page-scroll, .main-btn, p, span, li, a {
            font-family: 'Inter', sans-serif !important;
        }
        h1, h2, h3, h4, h5, h6, .header-title, .title {
            font-family: 'Outfit', sans-serif !important;
            font-weight: 700;
        }
        .header-hero {
            background-color: #0f172a !important; /* Deep navy / slate dark theme */
            background-image: none !important;
        }
        .header-hero-content .header-title {
            color: #ffffff !important;
        }
        .header-hero-content .header-title span {
            color: #0ea5e9 !important; /* Sky Blue Accent */
        }
        .header-hero-content .text {
            color: #94a3b8 !important;
        }
        .main-btn {
            background: #0ea5e9 !important;
            color: #ffffff !important;
            border: 2px solid #0ea5e9 !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 14px 0 rgba(14, 165, 233, 0.4);
            font-weight: 600;
        }
        .main-btn:hover {
            background: #0284c7 !important;
            border-color: #0284c7 !important;
            color: #ffffff !important;
        }
        .main-btn.btn-outline {
            background: transparent !important;
            color: #ffffff !important;
            border: 2px solid #ffffff !important;
            box-shadow: none;
        }
        .main-btn.btn-outline:hover {
            background: #ffffff !important;
            color: #0f172a !important;
        }
        .navbar-brand {
            font-family: 'Outfit', sans-serif !important;
            font-size: 1.8rem;
            color: #ffffff !important;
            font-weight: 800;
        }
        .navbar-brand span {
            color: #0ea5e9;
        }
        .sticky .navbar-brand {
            color: #0f172a !important;
        }
        .sticky .navbar-brand span {
            color: #0ea5e9 !important;
        }
        .services-title a {
            font-family: 'Outfit', sans-serif !important;
            font-weight: 600;
        }
        /* Pricing Section Styles */
        .pricing-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            transition: all 0.3s ease;
        }
        .pricing-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #0ea5e9;
        }
        .pricing-card.popular {
            border: 2px solid #0ea5e9;
            position: relative;
        }
        .pricing-card.popular .badge-popular {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: #0ea5e9;
            color: #ffffff;
            padding: 4px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .pricing-price {
            font-size: 2.25rem;
            font-weight: 800;
            color: #0f172a;
            font-family: 'Outfit', sans-serif;
        }
        .pricing-price span {
            font-size: 1rem;
            color: #64748b;
            font-weight: 400;
        }
        .pricing-features li {
            font-size: 0.95rem;
            color: #475569;
            margin-bottom: 12px;
        }
        .pricing-features li i {
            color: #10b981;
            margin-right: 8px;
        }
    </style>
</head>

<body>
    <!--====== PRELOADER PART START ======-->
    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--====== PRELOADER PART ENDS ======-->
    
    <!--====== HEADER PART START ======-->
    <header class="header-area">
        <div class="navbar-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="/">
                                Us<span>ahain.</span>
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <li class="nav-item active">
                                        <a class="page-scroll" href="#home">Beranda</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#demo-playground">Demo Simulator</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#why">Keunggulan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#sectors">Sektor</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#features">Fitur</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#security-flow">Keamanan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#pricing">Harga</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#faq">FAQ</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="/login">Masuk</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="text-info font-weight-bold" href="/register">Daftar</a>
                                    </li>
                                </ul>
                            </div> <!-- navbar collapse -->
                        </nav> <!-- navbar -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- navbar area -->

        <div id="home" class="header-hero bg_cover d-lg-flex align-items-center">
            
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
            <div class="shape shape-6"></div>
            
            <div class="container">
                <div class="row align-items-center justify-content-center justify-content-lg-between">
                    <div class="col-lg-7 col-md-10">
                        <div class="header-hero-content">
                            <h3 class="header-title wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.2s"><span>Operating System</span> Lengkap untuk UMKM Indonesia</h3>
                            <p class="text wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.6s">Mengelola bisnis jadi lebih mudah. Dilengkapi dengan POS mesin kasir pintar, manajemen inventori bahan baku (BOM), pembukuan otomatis laba-rugi, loyalitas CRM, kampanye WhatsApp otomatis, serta AI Business Co-Pilot yang andal.</p>
                            <ul class="d-flex align-items-center mt-4 flex-wrap" style="gap: 15px;">
                                <li><a href="/register" class="main-btn wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.8s">Daftar Gratis Sekarang</a></li>
                                <li><a href="/login" class="main-btn btn-outline wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.8s">Demo Dashboard</a></li>
                            </ul>
                        </div> <!-- header hero content -->
                    </div>
                    <div class="col-lg-5 col-md-6 col-sm-6 col-10">
                        <div class="header-image text-center mt-5 mt-lg-0">
                            <img src="<?= base_url('template/assets/images/header-app.png') ?>" alt="app" class="image img-fluid wow fadeInRightBig" data-wow-duration="1.3s" data-wow-delay="0.5s">
                            <div class="image-shape wow fadeInRightBig" data-wow-duration="1.3s" data-wow-delay="0.8s">
                                <img src="<?= base_url('template/assets/images/image-shape.svg') ?>" alt="shape">
                            </div>
                        </div> <!-- header image -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
            <div class="header-shape-1"></div> <!-- header shape -->
            <div class="header-shape-2">
                <img src="<?= base_url('template/assets/images/header-shape-2.svg') ?>" alt="shape">
            </div> <!-- header shape -->
        </div> <!-- header hero -->
    </header>
    <!--====== HEADER PART ENDS ======-->
    
    <!--====== DEMO PLAYGROUND PART START ======-->
    <section id="demo-playground" class="services-area pt-110 pb-120 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center pb-40">
                        <h3 class="title">Coba Demo Simulator Usahain</h3>
                        <p class="text">Rasakan langsung integrasi mesin Kasir POS, pemotongan stok bahan baku (BOM), buku Laba Rugi, dan AI Co-Pilot dalam satu klik!</p>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->
            
            <div class="row justify-content-center">
                <div class="col-lg-5 mb-4">
                    <div class="card border-0 shadow p-4 h-100 text-start" style="border-radius: 16px;">
                        <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-cash-register mr-2"></i> Layar Kasir POS</h5>
                        <p class="text-muted small mb-4">Klik produk di bawah untuk melakukan simulasi transaksi penjualan:</p>
                        
                        <div class="row">
                            <div class="col-6 mb-2" style="padding: 5px;">
                                <button type="button" class="btn btn-outline-dark p-3 w-100 text-center btn-product-demo border" data-id="kopi" data-name="Kopi Susu Aren" data-price="20000" style="background: transparent; border-radius: 12px;">
                                    <div class="mb-2" style="font-size: 2rem;"><i class="fas fa-coffee text-warning"></i></div>
                                    <div class="fw-bold small">Kopi Susu Aren</div>
                                    <div class="text-primary small fw-semibold mt-1">Rp 20.000</div>
                                    <div class="text-muted mt-1" style="font-size: 0.65rem; line-height: 1.1;">BOM: 15g Kopi, 150ml Susu</div>
                                </button>
                            </div>
                            <div class="col-6 mb-2" style="padding: 5px;">
                                <button type="button" class="btn btn-outline-dark p-3 w-100 text-center btn-product-demo border" data-id="croissant" data-name="Croissant Cokelat" data-price="25000" style="background: transparent; border-radius: 12px;">
                                    <div class="mb-2" style="font-size: 2rem;"><i class="fas fa-cookie text-warning"></i></div>
                                    <div class="fw-bold small">Croissant Cokelat</div>
                                    <div class="text-primary small fw-semibold mt-1">Rp 25.000</div>
                                    <div class="text-muted mt-1" style="font-size: 0.65rem; line-height: 1.1;">BOM: 1pcs Adonan</div>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold small">Keranjang Kasir:</span>
                                <button type="button" class="btn btn-sm btn-link text-danger p-0" id="btn-clear-demo">Reset Demo</button>
                            </div>
                            <div class="bg-light p-3 small" style="min-height: 120px; border-radius: 12px;" id="demo-cart-items">
                                <div class="text-muted text-center py-4">Belum ada item terpilih</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7 mb-4">
                    <div class="card border-0 shadow p-4 h-100 bg-dark text-white text-start" style="border-radius: 16px;">
                        <h5 class="fw-bold mb-4 text-warning"><i class="fas fa-server mr-2"></i> Output Sistem Usahain (Real-Time)</h5>
                        
                        <div class="row mb-4">
                            <!-- Stock BOM -->
                            <div class="col-md-6 mb-3" style="padding: 5px;">
                                <div class="p-3 h-100" style="background-color: rgba(108, 117, 125, 0.15) !important; border: 1px solid rgba(108, 117, 125, 0.3) !important; border-radius: 12px;">
                                    <h6 class="fw-bold mb-3 text-info small"><i class="fas fa-boxes mr-2"></i> Lacak Stok Bahan (BOM)</h6>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span>Biji Kopi:</span>
                                        <span class="fw-bold"><span id="stock-kopi">300</span> g</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span>Susu Cair:</span>
                                        <span class="fw-bold"><span id="stock-susu">2000</span> ml</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span>Adonan Croissant:</span>
                                        <span class="fw-bold"><span id="stock-croissant">10</span> pcs</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Financial P&L -->
                            <div class="col-md-6 mb-3" style="padding: 5px;">
                                <div class="p-3 h-100" style="background-color: rgba(108, 117, 125, 0.15) !important; border: 1px solid rgba(108, 117, 125, 0.3) !important; border-radius: 12px;">
                                    <h6 class="fw-bold mb-3 text-success small"><i class="fas fa-chart-line mr-2"></i> Laporan Keuangan (P&L)</h6>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span>Total Omzet:</span>
                                        <span class="fw-bold text-success">Rp <span id="val-omzet">0</span></span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span>Estimasi Laba Bersih:</span>
                                        <span class="fw-bold text-info">Rp <span id="val-laba">0</span></span>
                                    </div>
                                    <div class="text-muted mt-2" style="font-size: 0.65rem;">*Dihitung otomatis dari transaksi masuk</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- AI Co-Pilot Advisor -->
                        <div class="p-3 mb-3" style="background-color: rgba(108, 117, 125, 0.15) !important; border: 1px solid rgba(108, 117, 125, 0.3) !important; border-radius: 12px;">
                            <h6 class="fw-bold mb-2 text-warning small"><i class="fas fa-robot mr-2"></i> AI Business Co-Pilot Advisor</h6>
                            <p class="small mb-0" id="demo-ai-bubble" style="line-height: 1.4; color: #cbd5e1;">
                                "Selamat datang di simulator Usahain! Silakan klik salah satu tombol produk di kasir sebelah kiri. Anda akan melihat stok terpotong, laba rugi terupdate, dan saya akan memberikan rekomendasi bisnis secara instan."
                            </p>
                        </div>

                        <!-- WA Notification Alert -->
                        <div class="p-3" id="demo-wa-alert" style="display: none; background-color: rgba(40, 167, 69, 0.15) !important; border: 1px solid rgba(40, 167, 69, 0.3) !important; border-radius: 12px;">
                            <h6 class="fw-bold mb-1 text-success small" style="font-size: 0.75rem;"><i class="fab fa-whatsapp mr-2"></i> WhatsApp Gateway Terkirim (Pelanggan)</h6>
                            <p class="small text-white mb-0" id="demo-wa-text" style="font-size: 0.75rem; line-height: 1.2;"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== DEMO PLAYGROUND PART ENDS ======-->
    
    <!--====== SERVICES PART START ======-->
    <section id="why" class="services-area pt-110 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center pb-25">
                        <h3 class="title">Mengapa Memilih Usahain?</h3>
                        <p class="text">Kami merancang platform modular yang secara proaktif membantu operasional bisnis harian Anda, mendeteksi penyimpangan, serta mendongkrak retensi konsumen.</p>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-1 text-center mt-30 wow fadeInUpBig" data-wow-duration="1.3s" data-wow-delay="0.2s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-protection"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">Anti Bocor</a></h4>
                            <p class="text">Kasir wajib buka/tutup shift kas dengan pencocokan modal awal-akhir untuk meminimalisir manipulasi karyawan.</p>
                        </div>
                    </div> <!-- single services -->
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-2 text-center mt-30 wow fadeInUpBig" data-wow-duration="1.3s" data-wow-delay="0.4s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-layers"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">Inventori BOM</a></h4>
                            <p class="text">Stok bahan baku otomatis terpotong presisi per transaksi berdasarkan komposisi resep (Bill of Materials).</p>
                        </div>
                    </div> <!-- single services -->
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-3 text-center mt-30 wow fadeInUpBig" data-wow-duration="1.3s" data-wow-delay="0.6s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-bolt"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">AI Co-Pilot</a></h4>
                            <p class="text">Dapatkan rekomendasi bisnis instan, analisis omzet, dan rancangan draf promosi dari asisten cerdas AI.</p>
                        </div>
                    </div> <!-- single services -->
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="single-services services-color-4 text-center mt-30 wow fadeInUpBig" data-wow-duration="1.3s" data-wow-delay="0.8s">
                        <div class="services-icon d-flex align-items-center justify-content-center">
                            <i class="lni lni-grow"></i>
                        </div>
                        <div class="services-content">
                            <h4 class="services-title"><a href="#">Buku Keuangan</a></h4>
                            <p class="text">Laba Rugi otomatis terbentuk secara real-time dari pencatatan pengeluaran operasional dan omzet POS.</p>
                        </div>
                    </div> <!-- single services -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>
    <!--====== SERVICES PART ENDS ======-->
    
    <!--====== SEKTOR BISNIS PART START ======-->
    <section id="sectors" class="services-area pt-70 pb-120 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center pb-40">
                        <h3 class="title">Satu Sistem untuk Berbagai Sektor UMKM</h3>
                        <p class="text">Usahain dirancang modular agar bisa beradaptasi sempurna dengan kebutuhan operasional spesifik berbagai industri bisnis Anda.</p>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->
            <div class="row justify-content-center">
                <!-- Coffee Shop -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-center" style="border-radius: 12px;">
                        <div class="text-primary mb-3" style="font-size: 2.5rem;"><i class="fas fa-coffee"></i></div>
                        <h5 class="fw-bold mb-2">Coffee Shop & Cafe</h5>
                        <p class="text-muted small">Kelola komposisi bahan mentah seperti susu, sirup, dan biji kopi per cangkir secara akurat menggunakan resep Bill of Materials (BOM).</p>
                    </div>
                </div>
                <!-- Laundry -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-center" style="border-radius: 12px;">
                        <div class="text-info mb-3" style="font-size: 2.5rem;"><i class="fas fa-tshirt"></i></div>
                        <h5 class="fw-bold mb-2">Jasa Laundry</h5>
                        <p class="text-muted small">Manajemen status cucian pelanggan (antrean, proses cuci, setrika, selesai), integrasi timbangan kiloan, dan notifikasi WhatsApp otomatis saat selesai.</p>
                    </div>
                </div>
                <!-- Bengkel -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-center" style="border-radius: 12px;">
                        <div class="text-warning mb-3" style="font-size: 2.5rem;"><i class="fas fa-wrench"></i></div>
                        <h5 class="fw-bold mb-2">Bengkel & Servis</h5>
                        <p class="text-muted small">Catat nomor polisi kendaraan pelanggan, kelola status perbaikan montir, hitung komisi jasa montir, dan lacak stok suku cadang cadangan.</p>
                    </div>
                </div>
                <!-- Barbershop -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-center" style="border-radius: 12px;">
                        <div class="text-danger mb-3" style="font-size: 2.5rem;"><i class="fas fa-cut"></i></div>
                        <h5 class="fw-bold mb-2">Salon & Barbershop</h5>
                        <p class="text-muted small">Atur jadwal booking antrean konsumen, pembagian komisi karyawan (stylist/kapster) per kepala, dan program loyalitas poin belanja pelanggan.</p>
                    </div>
                </div>
                <!-- Klinik & Retail -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-center" style="border-radius: 12px;">
                        <div class="text-success mb-3" style="font-size: 2.5rem;"><i class="fas fa-shopping-bag"></i></div>
                        <h5 class="fw-bold mb-2">Ritel & Minimarket</h5>
                        <p class="text-muted small">Transaksi POS kasir super cepat dengan scanner barcode, tracking masa kadaluarsa (batch), dan penyesuaian stok opname fisik terjadwal.</p>
                    </div>
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>
    <!--====== SEKTOR BISNIS PART ENDS ======-->
    
    <!--====== ABOUT PART START ======-->
    <section id="features" class="about-area pt-70 pb-120">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-image mt-50 wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.5s">
                        <div class="about-shape"></div>
                        <img class="app img-fluid" src="<?= base_url('template/assets/images/about-app.png') ?>" alt="app">
                    </div> <!-- about image -->
                </div>
                <div class="col-lg-6">
                    <div class="about-content mt-50 wow fadeInRightBig" data-wow-duration="1.3s" data-wow-delay="0.5s">
                        <div class="section-title">
                            <h3 class="title">Kelola Bisnis Tanpa Hambatan</h3>
                            <p class="text">Dirancang khusus untuk Coffee Shop, Cafe, Laundry, Bengkel, Salon, Barbershop, hingga Retail. Aplikasi ini dilengkapi dengan antarmuka yang sangat responsif, mendukung transaksi online maupun offline-ready, serta dapat diakses melalui laptop, tablet, atau smartphone.</p>
                            <ul class="mt-4 pricing-features list-unstyled">
                                <li><i class="fas fa-check-circle"></i> Mesin POS Cepat dengan QRIS Dinamis & Cetak Struk</li>
                                <li><i class="fas fa-check-circle"></i> Loyalitas CRM Poin Belanja & Riwayat Konsumen</li>
                                <li><i class="fas fa-check-circle"></i> Log Audit Forensik & Keamanan Berlapis</li>
                                <li><i class="fas fa-check-circle"></i> Broadcast Pemasaran WhatsApp Campaign</li>
                            </ul>
                        </div> <!-- section title -->
                        <a href="/register" class="main-btn mt-4">Mulai Uji Coba Gratis</a>
                    </div> <!-- about content -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>
    <!--====== ABOUT PART ENDS ======-->

    <!--====== KEAMANAN & DEMO ALUR START ======-->
    <section id="security-flow" class="services-area pt-110 pb-120 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center pb-40">
                        <h3 class="title">Keamanan Forensik & Alur Kerja Terbimbing</h3>
                        <p class="text">Kami memadukan sistem otorisasi berlapis dengan mesin audit logs otomatis untuk mencegah fraud (kebocoran keuangan) dari level laci kasir hingga database pusat.</p>
                    </div>
                </div>
            </div>
            
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h4 class="fw-bold mb-3"><i class="fas fa-shield-alt text-primary mr-2"></i> Sistem Keamanan & Proteksi Forensik</h4>
                    <p class="text-secondary mb-4">Aplikasi Usahain memprioritaskan keamanan data bisnis Anda dengan proteksi enterprise-ready:</p>
                    <ul class="pricing-features list-unstyled">
                        <li class="mb-3"><i class="fas fa-check-circle text-primary mr-2"></i> <strong>Isolasi Multi-Tenant Mutlak:</strong> Data bisnis antar tenant dipisahkan secara fisik/logis pada database untuk mencegah kontaminasi dan kebocoran.</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-primary mr-2"></i> <strong>Mesin Audit Logs Forensik:</strong> Setiap aksi sensitif (penyesuaian stok, penghapusan item transaksi, perubahan data karyawan) dicatat lengkap dengan data IP, browser, dan waktu kejadian.</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-primary mr-2"></i> <strong>Otorisasi Hak Akses Multi-Role:</strong> Batasi hak akses kasir agar tidak bisa melihat keuntungan bersih, melarang stok opname, atau menghapus invoice transaksi tanpa approval Owner.</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-primary mr-2"></i> <strong>Proteksi Lisensi Kedaluwarsa:</strong> Middleware akan memblokir request transaksi POS secara real-time dan mengunci akses karyawan bila masa aktif langganan habis.</li>
                    </ul>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="bg-white p-4 shadow-sm border border-light-subtle" style="border-radius: 16px;">
                        <h5 class="fw-bold mb-3 text-start"><i class="fas fa-history text-danger mr-2"></i> Contoh Log Audit Forensik Sistem</h5>
                        <div class="table-responsive text-start">
                            <table class="table table-sm table-borderless small mb-0">
                                <thead>
                                    <tr class="border-bottom text-muted">
                                        <th>Waktu</th>
                                        <th>User</th>
                                        <th>Aktivitas</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-bottom">
                                        <td>10:08:12</td>
                                        <td><strong>Andi (Kasir)</strong></td>
                                        <td>Buka Shift (Modal Rp100k)</td>
                                        <td><span class="badge" style="background-color: rgba(40, 167, 69, 0.15); color: #28a745; border: none; font-size: 0.8rem; padding: 4px 8px; border-radius: 4px;">Sukses</span></td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td>10:15:33</td>
                                        <td><strong>Andi (Kasir)</strong></td>
                                        <td>Hapus Item Transaksi (Batal)</td>
                                        <td><span class="badge" style="background-color: rgba(220, 53, 69, 0.15); color: #dc3545; border: none; font-size: 0.8rem; padding: 4px 8px; border-radius: 4px;">Ditolak</span></td>
                                    </tr>
                                    <tr class="border-bottom">
                                        <td>11:30:05</td>
                                        <td><strong>Gilang (Owner)</strong></td>
                                        <td>Opname Bahan: Biji Kopi (-20gr)</td>
                                        <td><span class="badge" style="background-color: rgba(40, 167, 69, 0.15); color: #28a745; border: none; font-size: 0.8rem; padding: 4px 8px; border-radius: 4px;">Sukses</span></td>
                                    </tr>
                                    <tr>
                                        <td>15:45:00</td>
                                        <td><strong>Andi (Kasir)</strong></td>
                                        <td>Tutup Shift (Discrepancy: Rp0)</td>
                                        <td><span class="badge" style="background-color: rgba(40, 167, 69, 0.15); color: #28a745; border: none; font-size: 0.8rem; padding: 4px 8px; border-radius: 4px;">Sukses</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center mb-4">
                    <h4 class="fw-bold"><i class="fas fa-exchange-alt text-success mr-2"></i> Alur Kerja Operasional Harian</h4>
                    <p class="text-muted">Bagaimana Usahain membantu Anda bekerja setiap harinya dengan teratur</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="p-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;"><i class="fas fa-door-open"></i></div>
                        <h6 class="fw-bold mb-2">1. Buka Shift</h6>
                        <p class="small text-muted mb-0">Kasir menginput modal awal kas di laci fisik untuk membuka sesi transaksi harian.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="p-3">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;"><i class="fas fa-cash-register"></i></div>
                        <h6 class="fw-bold mb-2">2. Transaksi POS & BOM</h6>
                        <p class="small text-muted mb-0">Lakukan penjualan. Stok bahan baku otomatis berkurang real-time mengikuti resep produk.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="p-3">
                        <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;"><i class="fas fa-robot"></i></div>
                        <h6 class="fw-bold mb-2">3. Rekomendasi AI</h6>
                        <p class="small text-muted mb-0">AI Co-Pilot membaca performa toko dan menyusun kampanye promo WhatsApp secara otomatis.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="p-3">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;"><i class="fas fa-file-invoice-dollar"></i></div>
                        <h6 class="fw-bold mb-2">4. Tutup Shift & P&L</h6>
                        <p class="small text-muted mb-0">Kasir memasukkan uang fisik aktual. Sistem menghitung selisih kas dan menyusun Laporan Laba Rugi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== KEAMANAN & DEMO ALUR ENDS ======-->

    <!--====== PRICING SECTION START ======-->
    <!--====== PRICING SECTION START ======-->
    <section id="pricing" class="services-area pt-110 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center pb-40">
                        <h3 class="title">Pilihan Paket Langganan Sesuai Skala</h3>
                        <p class="text">Harga jujur dan transparan tanpa ada biaya tersembunyi. Pilih tipe pembayaran bulanan atau tahunan untuk diskon khusus hemat 20%.</p>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->

            <!-- Pricing Toggle Switch -->
            <div class="row justify-content-center mb-5">
                <div class="col-auto">
                    <div class="btn-group rounded-pill p-1 bg-light border" role="group" aria-label="Pricing Toggle" style="display: inline-flex;">
                        <button type="button" class="btn btn-primary rounded-pill px-4 py-2 text-white fw-bold border-0 shadow-sm" id="btn-monthly">Bayar Bulanan</button>
                        <button type="button" class="btn btn-light rounded-pill px-4 py-2 text-dark fw-bold border-0" id="btn-annually">Bayar Tahunan <span class="badge bg-success text-white ms-1">Hemat 20%</span></button>
                    </div>
                </div>
            </div>
            
            <div class="row justify-content-center g-4">
                <!-- Starter Plan -->
                <div class="col-md-4 mb-4">
                    <div class="pricing-card p-5 h-100 text-center">
                        <h4 class="fw-bold mb-3 text-secondary">Starter</h4>
                        <p class="text-muted small mb-4">Cocok untuk bisnis rintisan / outlet tunggal.</p>
                        <div class="pricing-price mb-4">
                            <span class="price-val" data-monthly="Rp 79.000" data-annual="Rp 63.200">Rp 79.000</span> <span class="price-period" style="font-size: 1rem; color: #64748b;">/ bulan</span>
                            <div class="small text-success price-total-annual d-none mt-2 fw-semibold">Total Rp 758.400 / tahun</div>
                        </div>
                        <ul class="pricing-features list-unstyled text-start mb-5">
                            <li><i class="fas fa-check"></i> 1 Cabang / Outlet</li>
                            <li><i class="fas fa-check"></i> Maks. 3 Staf Karyawan</li>
                            <li><i class="fas fa-check"></i> Kasir POS Utama & Shift</li>
                            <li><i class="fas fa-check"></i> Inventori Stok Dasar</li>
                            <li class="text-muted"><i class="fas fa-times text-danger"></i> Tanpa Resep BOM</li>
                            <li class="text-muted"><i class="fas fa-times text-danger"></i> Tanpa AI Business Co-Pilot</li>
                        </ul>
                        <a href="/register" class="btn btn-outline-primary w-100 py-3 rounded-lg fw-bold">Pilih Paket</a>
                    </div>
                </div>

                <!-- Scale Plan -->
                <div class="col-md-4 mb-4">
                    <div class="pricing-card popular p-5 h-100 text-center">
                        <span class="badge-popular">Paling Populer</span>
                        <h4 class="fw-bold mb-3 text-primary">Scale</h4>
                        <p class="text-muted small mb-4">Ideal untuk bisnis yang sedang berkembang pesat.</p>
                        <div class="pricing-price mb-4">
                            <span class="price-val" data-monthly="Rp 149.000" data-annual="Rp 119.200">Rp 149.000</span> <span class="price-period" style="font-size: 1rem; color: #64748b;">/ bulan</span>
                            <div class="small text-success price-total-annual d-none mt-2 fw-semibold">Total Rp 1.430.400 / tahun</div>
                        </div>
                        <ul class="pricing-features list-unstyled text-start mb-5">
                            <li><i class="fas fa-check"></i> Maks. 3 Cabang / Outlet</li>
                            <li><i class="fas fa-check"></i> Staf Karyawan Tanpa Batas</li>
                            <li><i class="fas fa-check"></i> Kasir POS Utama & Split Bill</li>
                            <li><i class="fas fa-check"></i> Inventori Lanjutan (BOM Resep)</li>
                            <li><i class="fas fa-check"></i> AI Co-Pilot & WhatsApp Campaign</li>
                            <li><i class="fas fa-check"></i> Laporan Laba Rugi Buku Keuangan</li>
                        </ul>
                        <a href="/register" class="btn btn-primary w-100 py-3 rounded-lg fw-bold text-white">Mulai Uji Coba</a>
                    </div>
                </div>

                <!-- Enterprise Plan -->
                <div class="col-md-4 mb-4">
                    <div class="pricing-card p-5 h-100 text-center">
                        <h4 class="fw-bold mb-3 text-info">Enterprise</h4>
                        <p class="text-muted small mb-4">Solusi terlengkap untuk jaringan bisnis besar.</p>
                        <div class="pricing-price mb-4">
                            <span class="price-val" data-monthly="Rp 249.000" data-annual="Rp 199.200">Rp 249.000</span> <span class="price-period" style="font-size: 1rem; color: #64748b;">/ bulan</span>
                            <div class="small text-success price-total-annual d-none mt-2 fw-semibold">Total Rp 2.390.400 / tahun</div>
                        </div>
                        <ul class="pricing-features list-unstyled text-start mb-5">
                            <li><i class="fas fa-check"></i> Cabang / Outlet Tanpa Batas</li>
                            <li><i class="fas fa-check"></i> Staf Karyawan Tanpa Batas</li>
                            <li><i class="fas fa-check"></i> Semua Fitur POS, BOM, & Finance</li>
                            <li><i class="fas fa-check"></i> Custom Domain Portal Loyalitas</li>
                            <li><i class="fas fa-check"></i> Dedicated WA Broadcast API</li>
                            <li><i class="fas fa-check"></i> Laporan Perpajakan Otomatis</li>
                        </ul>
                        <a href="/register" class="btn btn-outline-primary w-100 py-3 rounded-lg fw-bold">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== PRICING SECTION ENDS ======-->

    <!--====== TESTIMONIAL SECTION START ======-->
    <section id="testimonials" class="services-area pt-110 pb-120 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center pb-40">
                        <h3 class="title">Telah Dipercaya oleh Ribuan Pemilik UMKM</h3>
                        <p class="text">Baca cerita bagaimana Usahain membantu pemilik bisnis meningkatkan omzet dan meminimalisir kebocoran kasir.</p>
                    </div>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <!-- Testimonial 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-start">
                        <div class="text-warning mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-muted small mb-4">"Sejak pakai Usahain, saya bisa memantau 3 cabang kedai kopi saya dari satu dashboard tanpa takut adanya selisih uang kasir harian. Sistem shift kasirnya sangat ketat, dan AI Co-Pilot-nya membantu sekali membuat draf promo mingguan untuk WhatsApp."</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 45px; height: 45px; font-size: 0.9rem;">BS</div>
                            <div>
                                <h6 class="fw-bold mb-0" style="font-size: 0.95rem;">Budi Santoso</h6>
                                <small class="text-muted" style="font-size: 0.8rem;">Owner Kopi Nusantara</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-start">
                        <div class="text-warning mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-muted small mb-4">"Sistem resep bahan baku (BOM) di Usahain sangat presisi! Begitu menu kopi terjual, susu dan biji kopi di gudang langsung berkurang real-time. Melakukan pencocokan stok fisik (opname) jadi jauh lebih mudah dan transparan."</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 45px; height: 45px; font-size: 0.9rem;">RW</div>
                            <div>
                                <h6 class="fw-bold mb-0" style="font-size: 0.95rem;">Rina Wulandari</h6>
                                <small class="text-muted" style="font-size: 0.8rem;">Owner Bakery & Cafe</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card p-4 h-100 border-0 shadow-sm text-start">
                        <div class="text-warning mb-3">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-muted small mb-4">"Fitur status cucian antrean laundry yang terintegrasi notifikasi WhatsApp sangat disukai pelanggan kami. Poin loyalitas juga meningkatkan kedatangan ulang pelanggan hingga 30% dibanding sebelumnya."</p>
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 45px; height: 45px; font-size: 0.9rem;">HK</div>
                            <div>
                                <h6 class="fw-bold mb-0" style="font-size: 0.95rem;">Hendra Kusuma</h6>
                                <small class="text-muted" style="font-size: 0.8rem;">Owner Clean & Fresh Laundry</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== TESTIMONIAL SECTION ENDS ======-->

    <!--====== FAQ SECTION START ======-->
    <section id="faq" class="services-area pt-110 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section-title text-center pb-40">
                        <h3 class="title">Pertanyaan yang Sering Diajukan</h3>
                        <p class="text">Temukan jawaban cepat mengenai keamanan data, teknis sistem, dan berlangganan Usahain.</p>
                    </div>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="accordionFaq">
                        <!-- FAQ 1 -->
                        <div class="card mb-3 border rounded-3 overflow-hidden shadow-none">
                            <div class="card-header bg-white border-0 p-0" id="faqHeading1">
                                <button class="btn btn-block text-start fw-bold w-100 p-4" type="button" data-toggle="collapse" data-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1" style="font-family: 'Outfit', sans-serif !important; font-size: 1.05rem; border: none; background: transparent; box-shadow: none;">
                                    Apakah data bisnis saya aman dan terpisah dari tenant lain?
                                </button>
                            </div>
                            <div id="faqCollapse1" class="collapse show" aria-labelledby="faqHeading1" data-parent="#accordionFaq">
                                <div class="card-body text-secondary small pt-0 px-4 pb-4">
                                    Ya, mutlak aman. Usahain dibangun menggunakan arsitektur Multi-Tenant yang ketat. Setiap data (produk, transaksi, keuangan) diisolasi logis pada baris database menggunakan ID unik yang tidak dapat diakses atau disusupi oleh penyewa/tenant bisnis lain.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 2 -->
                        <div class="card mb-3 border rounded-3 overflow-hidden shadow-none">
                            <div class="card-header bg-white border-0 p-0" id="faqHeading2">
                                <button class="btn btn-block text-start fw-bold w-100 p-4 collapsed" type="button" data-toggle="collapse" data-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2" style="font-family: 'Outfit', sans-serif !important; font-size: 1.05rem; border: none; background: transparent; box-shadow: none;">
                                    Bagaimana jika koneksi internet saya terputus saat bertransaksi?
                                </button>
                            </div>
                            <div id="faqCollapse2" class="collapse" aria-labelledby="faqHeading2" data-parent="#accordionFaq">
                                <div class="card-body text-secondary small pt-0 px-4 pb-4">
                                    POS Kasir Usahain didesain dengan konsep online-first yang efisien. Jika koneksi terputus sesaat, sistem shift laci kas dan antrean transaksi lokal tetap aman. Kami menyarankan untuk selalu menjaga koneksi agar integrasi pemotongan stok bahan baku (BOM) berjalan real-time ke dasbor gudang utama.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 3 -->
                        <div class="card mb-3 border rounded-3 overflow-hidden shadow-none">
                            <div class="card-header bg-white border-0 p-0" id="faqHeading3">
                                <button class="btn btn-block text-start fw-bold w-100 p-4 collapsed" type="button" data-toggle="collapse" data-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3" style="font-family: 'Outfit', sans-serif !important; font-size: 1.05rem; border: none; background: transparent; box-shadow: none;">
                                    Apakah saya bisa menggunakan printer struk thermal saya sendiri?
                                </button>
                            </div>
                            <div id="faqCollapse3" class="collapse" aria-labelledby="faqHeading3" data-parent="#accordionFaq">
                                <div class="card-body text-secondary small pt-0 px-4 pb-4">
                                    Tentu bisa. POS Kasir Usahain mendukung format cetak struk ukuran standar thermal 58mm & 80mm secara langsung dari web browser. Anda bisa menyambungkannya ke printer bluetooth atau printer thermal USB kabel apa pun.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 4 -->
                        <div class="card mb-3 border rounded-3 overflow-hidden shadow-none">
                            <div class="card-header bg-white border-0 p-0" id="faqHeading4">
                                <button class="btn btn-block text-start fw-bold w-100 p-4 collapsed" type="button" data-toggle="collapse" data-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4" style="font-family: 'Outfit', sans-serif !important; font-size: 1.05rem; border: none; background: transparent; box-shadow: none;">
                                    Bagaimana cara kerja AI Co-Pilot Advisor di Usahain?
                                </button>
                            </div>
                            <div id="faqCollapse4" class="collapse" aria-labelledby="faqHeading4" data-parent="#accordionFaq">
                                <div class="card-body text-secondary small pt-0 px-4 pb-4">
                                    AI Co-Pilot kami bertindak sebagai konsultan bisnis pribadi Anda. Ia mendeteksi data rata-rata omzet harian Anda, memindai apakah ada selisih uang kas laci aktual dari kasir (fraud detection), memprediksi masa pakai bahan baku (stok forecasting), dan membantu merangkum draf teks promosi pemasaran WhatsApp.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== FAQ SECTION ENDS ======-->
    
    <!--====== CTA PART START ======-->
    <section id="download" class="download-area pt-70 pb-80 bg-light">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-6 col-md-9">
                    <div class="download-image mt-50 wow fadeInRightBig" data-wow-duration="1.3s" data-wow-delay="0.2s">
                        <img class="image img-fluid" src="<?= base_url('template/assets/images/download-app.png') ?>" alt="download">
                        
                        <div class="download-shape-1"></div>
                        <div class="download-shape-2">
                            <img class="svg" src="<?= base_url('template/assets/images/download-shape.svg') ?>" alt="shape">
                        </div>
                    </div> <!-- download image -->
                </div>
                <div class="col-lg-6">
                    <div class="download-content mt-45 wow fadeInLeftBig" data-wow-duration="1.3s" data-wow-delay="0.5s">
                        <h3 class="download-title">Siap Mengakselerasi Bisnis Anda?</h3>
                        <p class="text">Daftarkan akun Owner sekarang dan nikmati masa uji coba gratis seluruh fitur paket Scale selama 14 hari penuh. Atur operasional cabang dan hilangkan kebocoran laci kas kasir hari ini.</p>
                        <div class="mt-4">
                            <a href="/register" class="main-btn py-3 px-5">Mulai Uji Coba Gratis</a>
                        </div>
                    </div> <!-- download image -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>
    <!--====== CTA PART ENDS ======-->
    
    <!--====== FOOTER PART START ======-->
    <footer id="footer" class="footer-area">
        
        <div class="footer-shape shape-1"></div>
        <div class="footer-shape shape-2"></div>
        <div class="footer-shape shape-3"></div>
        <div class="footer-shape shape-4"></div>
        <div class="footer-shape shape-5"></div>
        <div class="footer-shape shape-6"></div>
        <div class="footer-shape shape-7"></div>
        <div class="footer-shape shape-8">
            <img class="svg" src="<?= base_url('template/assets/images/footer-shape.svg') ?>" alt="Shape">
        </div>
        
        <div class="footer-widget pt-30 pb-80">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-about mt-50 wow fadeIn" data-wow-duration="1.3s" data-wow-delay="0.2s">
                            <a class="logo navbar-brand" href="#" >
                                Us<span>ahain.</span>
                            </a>
                            <p class="text">Operating System Terintegrasi Bertenaga AI Pertama di Indonesia untuk Manajemen Cabang, Mesin Kasir POS, Inventori Bahan Baku, dan CRM Promosi.</p>
                            <ul class="social">
                                <li><a href="#"><i class="lni lni-facebook"></i></a></li>
                                <li><a href="#"><i class="lni lni-twitter"></i></a></li>
                                <li><a href="#"><i class="lni lni-instagram"></i></a></li>
                                <li><a href="#"><i class="lni lni-linkedin"></i></a></li>
                            </ul>
                        </div> <!-- footer about -->
                    </div> 
                    <div class="col-lg-5 col-md-6">
                        <div class="footer-link d-flex flex-wrap">
                            <div class="footer-link-wrapper mt-45 wow fadeIn" data-wow-duration="1.3s" data-wow-delay="0.4s">
                                <div class="footer-title">
                                    <h4 class="title">Tautan Cepat</h4>
                                </div>
                                <ul class="link">
                                    <li><a class="page-scroll" href="#home">Beranda</a></li>
                                    <li><a class="page-scroll" href="#demo-playground">Demo Simulator</a></li>
                                    <li><a class="page-scroll" href="#why">Keunggulan</a></li>
                                    <li><a class="page-scroll" href="#sectors">Sektor</a></li>
                                    <li><a class="page-scroll" href="#features">Fitur</a></li>
                                    <li><a class="page-scroll" href="#security-flow">Keamanan</a></li>
                                    <li><a class="page-scroll" href="#pricing">Harga</a></li>
                                    <li><a class="page-scroll" href="#faq">FAQ</a></li>
                                    <li><a class="" href="/login">Masuk Dashboard</a></li>
                                </ul>
                            </div> <!-- footer link wrapper -->
                            
                            <div class="footer-link-wrapper mt-45 wow fadeIn" data-wow-duration="1.3s" data-wow-delay="0.6s">
                                <div class="footer-title">
                                    <h4 class="title">Bantuan & Legal</h4>
                                </div>
                                <ul class="link">
                                    <li><a class="" href="#">Pusat Bantuan</a></li>
                                    <li><a class="" href="#">Kebijakan Privasi</a></li>
                                    <li><a class="" href="#">Syarat & Ketentuan</a></li>
                                    <li><a class="" href="#">Kontak Kami</a></li>
                                </ul>
                            </div> <!-- footer link wrapper -->
                        </div> <!-- footer link -->
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-contact mt-45 wow fadeIn" data-wow-duration="1.3s" data-wow-delay="0.8s">
                            <div class="footer-title">
                                <h4 class="title">Hubungi Kami</h4>
                            </div>
                            <ul class="contact-list">
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text"><i class="lni lni-phone"></i> +62-21-9988-7766</p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text"><a href="#"><i class="lni lni-envelope"></i> info@usahain.co.id</a></p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text"><a href="#"><i class="lni lni-world"></i> www.usahain.co.id</a></p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                                <li>
                                    <div class="contact-info d-flex">
                                        <div class="info-content media-body">
                                            <p class="text"><i class="lni lni-map"></i> Menara Sentral Lt. 24, Kuningan, Jakarta Selatan, Indonesia.</p>
                                        </div>
                                    </div> <!-- contact info -->
                                </li>
                            </ul> <!-- contact list -->
                        </div> <!-- footer contact -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- footer widget -->
        
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="copyright d-sm-flex justify-content-between">
                            <div class="copyright-text text-center">
                                <p class="text">&copy; <?= date('Y') ?> Usahain. Seluruh hak cipta dilindungi.</p>
                            </div> <!-- copyright text -->
                            
                            <div class="copyright-privacy text-center">
                                <a href="#">Report Issues</a>
                            </div> <!-- copyright privacy -->
                        </div> <!-- copyright -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- footer copyright -->
    </footer>
    <!--====== FOOTER PART ENDS ======-->
    
    <!--====== BACK TOP TOP PART START ======-->
    <a href="#" class="back-to-top"><i class="lni lni-chevron-up"></i></a>
    <!--====== BACK TOP TOP PART ENDS ======-->

    <!--====== Jquery js ======-->
    <script src="<?= base_url('template/assets/js/vendor/jquery-1.12.4.min.js') ?>"></script>
    <script src="<?= base_url('template/assets/js/vendor/modernizr-3.7.1.min.js') ?>"></script>
    
    <!--====== Bootstrap js ======-->
    <script src="<?= base_url('template/assets/js/popper.min.js') ?>"></script>
    <script src="<?= base_url('template/assets/js/bootstrap.min.js') ?>"></script>
    
    <!--====== WOW js ======-->
    <script src="<?= base_url('template/assets/js/wow.min.js') ?>"></script>
    
    <!--====== Scrolling Nav js ======-->
    <script src="<?= base_url('template/assets/js/jquery.easing.min.js') ?>"></script>
    <script src="<?= base_url('template/assets/js/scrolling-nav.js') ?>"></script>
    
    <!--====== Main js ======-->
    <script src="<?= base_url('template/assets/js/main.js') ?>"></script>
    
    <script>
        $(document).ready(function() {
            // Interactive Pricing Switcher
            $('#btn-monthly').click(function() {
                $(this).removeClass('btn-light text-dark').addClass('btn-primary text-white shadow-sm');
                $('#btn-annually').removeClass('btn-primary text-white shadow-sm').addClass('btn-light text-dark');
                $('.price-val').each(function() {
                    $(this).text($(this).data('monthly'));
                });
                $('.price-total-annual').addClass('d-none');
            });
            
            $('#btn-annually').click(function() {
                $(this).removeClass('btn-light text-dark').addClass('btn-primary text-white shadow-sm');
                $('#btn-monthly').removeClass('btn-primary text-white shadow-sm').addClass('btn-light text-dark');
                $('.price-val').each(function() {
                    $(this).text($(this).data('annual'));
                });
                $('.price-total-annual').removeClass('d-none');
            });
            // Interactive Demo Playground Simulator
            let stockKopi = 300;
            let stockSusu = 2000;
            let stockCroissant = 10;
            let omzet = 0;
            let cart = [];

            function updateDemoDisplay() {
                $('#stock-kopi').text(stockKopi);
                $('#stock-susu').text(stockSusu);
                $('#stock-croissant').text(stockCroissant);
                $('#val-omzet').text(omzet.toLocaleString('id-ID'));
                $('#val-laba').text((omzet * 0.6).toLocaleString('id-ID')); // 60% profit margin

                if (cart.length === 0) {
                    $('#demo-cart-items').html('<div class="text-muted text-center py-4">Belum ada item terpilih</div>');
                } else {
                    let cartHtml = '';
                    cart.forEach(function(item) {
                        cartHtml += `<div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-1">
                            <span><strong>${item.name}</strong></span>
                            <span>Rp ${item.price.toLocaleString('id-ID')}</span>
                        </div>`;
                    });
                    $('#demo-cart-items').html(cartHtml);
                }
            }

            $('.btn-product-demo').click(function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let price = parseInt($(this).data('price'));

                // Validate stock
                if (id === 'kopi') {
                    if (stockKopi < 15 || stockSusu < 150) {
                        $('#demo-ai-bubble').html('"Aduh! Bahan baku Kopi Susu Aren (Kopi/Susu) Anda habis di gudang. AI menyarankan: lakukan pemesanan ulang (Restock) bahan baku sekarang agar tidak kehilangan penjualan!"');
                        return;
                    }
                    stockKopi -= 15;
                    stockSusu -= 150;
                } else if (id === 'croissant') {
                    if (stockCroissant < 1) {
                        $('#demo-ai-bubble').html('"Stok adonan Croissant habis! AI mendeteksi sisa stok kritis. Segera lakukan audit forensik pengeluaran stok atau buat pesanan pembelian ke supplier."');
                        return;
                    }
                    stockCroissant -= 1;
                }

                // Add to cart and revenue
                cart.push({name: name, price: price});
                omzet += price;
                updateDemoDisplay();

                // Generate AI message based on sale
                if (id === 'kopi') {
                    $('#demo-ai-bubble').html(`"Transaksi Kopi Susu Aren sukses! Stok Kopi berkurang 15g, Susu berkurang 150ml. Laba Rugi bertambah +Rp 12.000. AI menyarankan: Buat draf WhatsApp promo untuk paket bundling Kopi + Croissant agar laba Anda naik 25%!"`);
                    $('#demo-wa-text').text(`Halo Kak! Terima kasih telah membeli Kopi Susu Aren di kedai kami. Kamu mendapatkan +20 Poin Loyalitas!`);
                    $('#demo-wa-alert').slideDown();
                } else if (id === 'croissant') {
                    $('#demo-ai-bubble').html(`"Croissant Cokelat sukses dijual! Buku kas mencatat profit margin Rp 15.000. AI menyarankan: Kirim WhatsApp campaign promo Croissant hari ini karena sisa adonan tinggal ${stockCroissant} pcs!"`);
                    $('#demo-wa-text').text(`Terima kasih telah berbelanja! Dapatkan diskon 10% untuk pembelian Croissant berikutnya menggunakan kode voucher: PROMOAI`);
                    $('#demo-wa-alert').slideDown();
                }
            });

            $('#btn-clear-demo').click(function() {
                stockKopi = 300;
                stockSusu = 2000;
                stockCroissant = 10;
                omzet = 0;
                cart = [];
                updateDemoDisplay();
                $('#demo-ai-bubble').html('"Simulator di-reset. Silakan klik tombol produk kasir di sebelah kiri untuk menguji sistem terintegrasi Usahain."');
                $('#demo-wa-alert').slideUp();
            });
        });
    </script>
</body>

</html>
