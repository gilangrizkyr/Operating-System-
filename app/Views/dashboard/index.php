<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Content Header (Page header) -->
<div class="content-header mb-4">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <h1 class="m-0 fs-2 text-dark">Selamat Datang, <?= esc(session()->get('full_name')) ?>!</h1>
            <p class="text-muted mb-0">Berikut adalah ringkasan operasional bisnis Anda hari ini.</p>
        </div>
        <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
            <span class="text-secondary me-2"><i class="far fa-calendar-alt me-1"></i> Hari ini:</span>
            <span class="fw-semibold text-primary"><?= date('d F Y') ?></span>
        </div>
    </div>
</div>

<!-- Info boxes -->
<div class="row">
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="card h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase small fw-bold">Cabang / Outlet</span>
                    <h3 class="mt-2 mb-0 font-monospace text-dark"><?= $outletsCount ?? 0 ?></h3>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 fs-3">
                    <i class="fas fa-store"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="card h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase small fw-bold">Varian Produk</span>
                    <h3 class="mt-2 mb-0 font-monospace text-dark"><?= $productsCount ?? 0 ?></h3>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 fs-3">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="card h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase small fw-bold">Shift Aktif</span>
                    <h3 class="mt-2 mb-0 font-monospace text-dark"><?= $shiftsCount ?? 0 ?></h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 fs-3">
                    <i class="fas fa-cash-register"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="card h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted text-uppercase small fw-bold">Transaksi</span>
                    <h3 class="mt-2 mb-0 font-monospace text-dark"><?= $transactionsCount ?? 0 ?></h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 fs-3">
                    <i class="fas fa-shopping-basket"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- AI Advisor Insight Widget -->
    <div class="col-md-8 mb-4">
        <div class="card border-start border-4 border-info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-2">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h5 class="card-title mb-0 text-info fw-bold">AI Business Co-Pilot Advisor</h5>
                </div>
                <p class="card-text text-secondary">
                    "Halo <strong><?= esc(session()->get('full_name')) ?></strong>, saya telah menganalisis penjualan terakhir di bisnis <strong><?= esc(session()->get('business_name')) ?></strong>. 
                    Berikut adalah analisis ringkas dari saya:"
                </p>
                <div class="bg-light p-3 rounded-3 border border-light-subtle mb-3">
                    <ul class="mb-0 text-secondary">
                        <li class="mb-2"><strong>Analisis Menu:</strong> Kopi Cafe Latte Warm memiliki tingkat pemesanan yang cukup tinggi, pastikan persediaan <strong>Susu Segar UHT</strong> tetap terjaga di gudang.</li>
                        <li class="mb-2"><strong>Prediksi Stok:</strong> Stok bahan baku <strong>Biji Kopi Arabika</strong> diperkirakan akan mencukupi kebutuhan hingga 25 hari ke depan berdasarkan tren rata-rata konsumsi.</li>
                        <li><strong>Rekomendasi Promosi:</strong> Anda dapat membuat promosi bertarget diskon 15% khusus pembelian menu Cafe Latte di hari Selasa sore untuk meningkatkan volume penjualan pada jam sepi.</li>
                    </ul>
                </div>
                <a href="/crm/campaign" class="btn btn-outline-info btn-sm rounded-pill"><i class="fab fa-whatsapp me-1"></i> Buat WA Broadcast Promo</a>
            </div>
        </div>
    </div>

    <!-- Active Outlet Info -->
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                <h5 class="card-title fw-bold m-0"><i class="fas fa-map-marker-alt text-danger me-2"></i> Cabang Aktif</h5>
            </div>
            <div class="card-body px-4">
                <div class="list-group list-group-flush">
                    <?php if (!empty($outlets)): ?>
                        <?php foreach($outlets as $outlet): ?>
                            <div class="list-group-item px-0 py-3 d-flex align-items-center justify-content-between bg-transparent">
                                <div>
                                    <h6 class="mb-0 fw-semibold text-dark"><?= esc($outlet['name']) ?></h6>
                                    <small class="text-muted"><i class="fas fa-phone-alt me-1"></i> <?= esc($outlet['phone'] ?? '-') ?></small>
                                </div>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Aktif</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-4">Belum ada cabang terdaftar.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
