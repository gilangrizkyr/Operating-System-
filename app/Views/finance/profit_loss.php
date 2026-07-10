<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0">Analisis kinerja keuangan usaha Anda dalam periode tertentu berdasarkan omzet, COGS (HPP), dan biaya operasional.</p>
        </div>
        <div>
            <a href="/finance" class="btn btn-outline-secondary fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Buku Biaya
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form action="/finance/profit-loss" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="filterStartDate" class="form-label small fw-semibold text-secondary mb-1">Tanggal Mulai</label>
                    <input type="date" class="form-control" name="start_date" id="filterStartDate" value="<?= esc($startDate) ?>">
                </div>
                <div class="col-md-3">
                    <label for="filterEndDate" class="form-label small fw-semibold text-secondary mb-1">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="end_date" id="filterEndDate" value="<?= esc($endDate) ?>">
                </div>
                <div class="col-md-3">
                    <label for="filterOutletId" class="form-label small fw-semibold text-secondary mb-1">Cabang / Outlet</label>
                    <select class="form-select" name="outlet_id" id="filterOutletId">
                        <option value="all" <?= $selectedOutlet === 'all' ? 'selected' : '' ?>>Semua Cabang</option>
                        <?php foreach ($outlets as $out): ?>
                            <option value="<?= esc($out['id']) ?>" <?= $selectedOutlet === $out['id'] ? 'selected' : '' ?>><?= esc($out['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                        <i class="fas fa-filter me-1"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Income Statement Structure -->
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <div class="card-header bg-white border-bottom py-3 text-center">
                    <h5 class="fw-bold text-dark mb-1">LAPORAN LABA RUGI</h5>
                    <p class="text-muted small mb-0">
                        Periode: <span class="font-monospace fw-semibold"><?= date('d M Y', strtotime($startDate)) ?></span> s/d 
                        <span class="font-monospace fw-semibold"><?= date('d M Y', strtotime($endDate)) ?></span>
                    </p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    
                    <!-- 1. REVENUE SECTION -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary text-uppercase border-bottom pb-2 mb-3">1. Pendapatan Penjualan</h6>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary ps-3">Penjualan Kotor (Subtotal POS)</span>
                            <span class="font-monospace">Rp <?= number_format($grossRevenue, 2, ',', '.') ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2 text-danger">
                            <span class="text-secondary ps-3">Potongan Diskon Penjualan</span>
                            <span class="font-monospace">(Rp <?= number_format($totalDiscountsGiven, 2, ',', '.') ?>)</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2 fw-semibold border-top pt-2 mt-2">
                            <span class="text-dark ps-3">TOTAL PENDAPATAN BERSIH</span>
                            <span class="font-monospace text-dark border-bottom border-dark pb-1">Rp <?= number_format($netSalesRevenue, 2, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- 2. COGS (HPP) SECTION -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary text-uppercase border-bottom pb-2 mb-3">2. Harga Pokok Penjualan (HPP / COGS)</h6>
                        
                        <div class="d-flex justify-content-between mb-2 text-danger">
                            <span class="text-secondary ps-3">Biaya Pokok Bahan Baku & Resep</span>
                            <span class="font-monospace">(Rp <?= number_format($totalCOGS, 2, ',', '.') ?>)</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2 fw-semibold border-top pt-2 mt-2">
                            <span class="text-dark ps-3">TOTAL HARGA POKOK PENJUALAN</span>
                            <span class="font-monospace text-dark border-bottom border-dark pb-1">(Rp <?= number_format($totalCOGS, 2, ',', '.') ?>)</span>
                        </div>
                    </div>

                    <!-- 3. GROSS PROFIT SECTION -->
                    <div class="mb-5 bg-light p-3 rounded-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark ps-2">LABA KOTOR (GROSS PROFIT)</span>
                        <span class="font-monospace fw-bold fs-5 text-success">Rp <?= number_format($grossProfit, 2, ',', '.') ?></span>
                    </div>

                    <!-- 4. OPERATING EXPENSES SECTION -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary text-uppercase border-bottom pb-2 mb-3">3. Biaya Operasional Usaha</h6>
                        
                        <?php if (empty($expenseCategories)): ?>
                            <div class="text-secondary ps-3 small mb-2 italic">Tidak ada pengeluaran operasional tercatat dalam periode ini.</div>
                        <?php else: ?>
                            <?php foreach ($expenseCategories as $catName => $catAmount): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-secondary ps-3"><?= esc($catName) ?></span>
                                    <span class="font-monospace text-danger">(Rp <?= number_format($catAmount, 2, ',', '.') ?>)</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between mb-2 fw-semibold border-top pt-2 mt-2">
                            <span class="text-dark ps-3">TOTAL BIAYA OPERASIONAL</span>
                            <span class="font-monospace text-dark border-bottom border-dark pb-1">(Rp <?= number_format($totalOperatingExpenses, 2, ',', '.') ?>)</span>
                        </div>
                    </div>

                    <!-- 5. NET PROFIT SECTION -->
                    <div class="border-top border-2 pt-4 mt-5 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-dark mb-0">LABA BERSIH OPERASIONAL (NET PROFIT)</h5>
                            <small class="text-secondary">Sebelum pajak penghasilan usaha badan.</small>
                        </div>
                        <div class="text-end">
                            <h3 class="fw-bold <?= $netOperatingProfit >= 0 ? 'text-success' : 'text-danger' ?> font-monospace mb-0">
                                Rp <?= number_format($netOperatingProfit, 2, ',', '.') ?>
                            </h3>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
