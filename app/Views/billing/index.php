<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Subscription Status Card -->
    <div class="col-12 col-lg-4 mb-4">
        <div class="card bg-dark text-white border-0 shadow-lg h-100 overflow-hidden position-relative">
            <!-- Decorative Accent Gradient overlay -->
            <div class="position-absolute top-0 end-0 p-3 opacity-20" style="font-size: 8rem; line-height: 1; pointer-events: none;">
                <i class="fas fa-credit-card text-info"></i>
            </div>
            <div class="card-body d-flex flex-column justify-content-between p-4 z-1">
                <div>
                    <h5 class="text-uppercase text-info tracking-wider mb-1" style="font-size: 0.8rem; font-weight: 700;">Status Langganan</h5>
                    <h2 class="font-weight-bold mb-3"><?= esc($tenant['business_name']) ?></h2>
                    
                    <div class="d-flex align-items-center mb-4">
                        <?php 
                        $status = $tenant['subscription_status'];
                        $badgeClass = 'bg-secondary';
                        $statusText = 'Tidak Aktif';
                        if ($status === 'trial') {
                            $badgeClass = 'bg-warning text-dark';
                            $statusText = 'Masa Uji Coba (Trial)';
                        } elseif ($status === 'active') {
                            $badgeClass = 'bg-success text-white';
                            $statusText = 'Aktif (Premium)';
                        } elseif ($status === 'expired') {
                            $badgeClass = 'bg-danger text-white';
                            $statusText = 'Kedaluwarsa';
                        }
                        ?>
                        <span class="badge <?= $badgeClass ?> px-3 py-2 rounded-pill font-weight-bold fs-6">
                            <?= $statusText ?>
                        </span>
                    </div>

                    <div class="border-top border-secondary pt-3 mt-2">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50">Sisa Masa Aktif:</span>
                            <span class="fw-bold text-white fs-5"><?= $remainingDays ?> Hari</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-white-50">Berlaku Sampai:</span>
                            <span class="fw-bold text-info"><?= date('d M Y, H:i', strtotime($tenant['subscription_until'])) ?></span>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="small text-white-50 mb-0">
                        <i class="fas fa-info-circle me-1 text-info"></i> Selalu perbarui langganan Anda tepat waktu untuk menghindari pemblokiran akses operasional mesin kasir POS.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Promo Box Card -->
    <div class="col-12 col-lg-8 mb-4">
        <div class="card border-0 shadow h-100 p-3" style="background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 50px; height: 50px; min-width: 50px;">
                        <i class="fas fa-percent fs-4"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 text-dark font-weight-bold">Hemat s/d 20% dengan Paket Jangka Panjang!</h4>
                        <p class="text-secondary mb-0">Pilih durasi paket 6 Bulan (Diskon 10%) atau 12 Bulan (Diskon 20%) untuk efisiensi biaya operasional UMKM Anda.</p>
                    </div>
                </div>
                <div class="row text-center mt-3 g-2">
                    <div class="col-4">
                        <div class="p-3 bg-white border rounded shadow-sm">
                            <span class="d-block text-secondary small">1 Bulan</span>
                            <span class="fw-bold text-primary">Normal</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-white border border-info rounded shadow-sm position-relative">
                            <span class="badge bg-danger position-absolute top-0 start-50 translate-middle" style="font-size: 0.6rem;">SAVE 10%</span>
                            <span class="d-block text-secondary small">6 Bulan</span>
                            <span class="fw-bold text-info">Diskon 10%</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-white border border-success rounded shadow-sm position-relative">
                            <span class="badge bg-success position-absolute top-0 start-50 translate-middle" style="font-size: 0.6rem;">BEST VALUE</span>
                            <span class="d-block text-secondary small">12 Bulan</span>
                            <span class="fw-bold text-success">Diskon 20%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pricing Plans Header -->
<div class="text-center my-4">
    <h2 class="font-weight-bold text-dark mb-1">Pilih Paket Langganan Usahain</h2>
    <p class="text-secondary">Tingkatkan produktivitas bisnis Anda dengan akses penuh fitur premium</p>
</div>

<!-- Pricing Plans Cards -->
<div class="row g-4 justify-content-center">
    <!-- STARTER PLAN -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-lg h-100 text-center transition-all hover-translate-y">
            <div class="card-header bg-white pt-4 pb-3 border-0">
                <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill mb-2 fw-semibold">STARTER</span>
                <h3 class="font-weight-bold mb-2">Rp 79.000 <span class="fs-6 text-muted">/ bln</span></h3>
                <p class="text-muted small">Cocok untuk usaha mikro / pemula</p>
            </div>
            <div class="card-body px-4 py-3">
                <ul class="list-unstyled text-start mb-0">
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Maksimal 1 Outlet Utama</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Maksimal 3 Karyawan</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Fitur POS & Inventory Dasar</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2 text-muted">
                        <i class="fas fa-times-circle text-danger"></i>
                        <span class="text-decoration-line-through">AI Co-Pilot & Laporan Laba Rugi</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2 text-muted">
                        <i class="fas fa-times-circle text-danger"></i>
                        <span class="text-decoration-line-through">Integrasi WhatsApp & Broadcast</span>
                    </li>
                </ul>
            </div>
            <div class="card-footer bg-white border-0 pb-4">
                <button type="button" class="btn btn-outline-primary w-100 py-2 fw-bold open-pay-modal" data-plan="starter" data-plan-name="Starter Plan" data-price="79000">
                    Pilih Paket Starter
                </button>
            </div>
        </div>
    </div>

    <!-- SCALE PLAN -->
    <div class="col-12 col-md-4">
        <div class="card border-info shadow-lg h-100 text-center transition-all hover-translate-y position-relative" style="border-width: 2px;">
            <div class="position-absolute top-0 start-50 translate-middle">
                <span class="badge bg-info text-white px-3 py-1 rounded-pill fw-bold">POPULER & REKOMENDASI</span>
            </div>
            <div class="card-header bg-white pt-4 pb-3 border-0">
                <span class="badge bg-info-subtle text-info px-3 py-1 rounded-pill mb-2 fw-semibold">SCALE</span>
                <h3 class="font-weight-bold mb-2">Rp 149.000 <span class="fs-6 text-muted">/ bln</span></h3>
                <p class="text-muted small">Untuk bisnis berkembang & multi-cabang</p>
            </div>
            <div class="card-body px-4 py-3">
                <ul class="list-unstyled text-start mb-0">
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span><strong>Maksimal 3 Outlet</strong></span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Staf & Karyawan Tanpa Batas</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>POS, Inventory Advanced & Resep (BOM)</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span><strong>AI Co-Pilot & Laporan Laba Rugi</strong></span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2 text-muted">
                        <i class="fas fa-times-circle text-danger"></i>
                        <span class="text-decoration-line-through">Integrasi WA Campaign API Dedicated</span>
                    </li>
                </ul>
            </div>
            <div class="card-footer bg-white border-0 pb-4">
                <button type="button" class="btn btn-primary w-100 py-2 fw-bold open-pay-modal" data-plan="scale" data-plan-name="Scale Plan" data-price="149000">
                    Pilih Paket Scale
                </button>
            </div>
        </div>
    </div>

    <!-- ENTERPRISE PLAN -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-lg h-100 text-center transition-all hover-translate-y">
            <div class="card-header bg-white pt-4 pb-3 border-0">
                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill mb-2 fw-semibold">ENTERPRISE</span>
                <h3 class="font-weight-bold mb-2">Rp 249.000 <span class="fs-6 text-muted">/ bln</span></h3>
                <p class="text-muted small">Skala korporat & fitur terlengkap</p>
            </div>
            <div class="card-body px-4 py-3">
                <ul class="list-unstyled text-start mb-0">
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span><strong>Outlet Tanpa Batas</strong></span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Semua Fitur POS, Inventory & Finance</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Asisten Bisnis AI Co-Pilot Full</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span><strong>Integrasi WA Broadcast API Dedicated</strong></span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>Layanan Prioritas Bantuan 24/7</span>
                    </li>
                </ul>
            </div>
            <div class="card-footer bg-white border-0 pb-4">
                <button type="button" class="btn btn-outline-success w-100 py-2 fw-bold open-pay-modal" data-plan="enterprise" data-plan-name="Enterprise Plan" data-price="249000">
                    Pilih Paket Enterprise
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MOCK PAYMENT MODAL -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title font-weight-bold" id="paymentModalLabel">
                    <i class="fas fa-credit-card me-2 text-info"></i> Gateway Pembayaran Simulasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Summary Detail -->
                <div class="bg-light p-3 rounded-lg mb-4" style="border-radius: 12px;">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Paket Dipilih:</span>
                        <strong id="modalPlanName" class="text-dark">-</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Durasi Sewa:</span>
                        <select class="form-select form-select-sm w-50" id="durationSelect">
                            <option value="1">1 Bulan (Normal)</option>
                            <option value="6">6 Bulan (Diskon 10%)</option>
                            <option value="12">12 Bulan (Diskon 20%)</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-2">
                        <span class="text-dark fw-bold">Total Pembayaran:</span>
                        <strong id="modalTotalPrice" class="text-primary fs-5">-</strong>
                    </div>
                </div>

                <!-- Tabs Payment Methods -->
                <h6 class="fw-bold mb-3 text-secondary text-uppercase" style="font-size: 0.75rem; tracking-wider: 1px;">Metode Pembayaran</h6>
                <ul class="nav nav-pills nav-fill mb-3" id="paymentMethodsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active py-2" id="qris-tab" data-bs-toggle="tab" data-bs-target="#qris-payment" type="button" role="tab" aria-selected="true">
                            <i class="fas fa-qrcode me-1"></i> QRIS Instan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-2" id="va-tab" data-bs-toggle="tab" data-bs-target="#va-payment" type="button" role="tab" aria-selected="false">
                            <i class="fas fa-university me-1"></i> Virtual Account
                        </button>
                    </li>
                </ul>

                <div class="tab-content border p-3 rounded" style="border-radius: 12px; background-color: #fafafa;">
                    <!-- QRIS -->
                    <div class="tab-pane fade show active text-center" id="qris-payment" role="tabpanel">
                        <p class="small text-muted mb-2">Scan kode QRIS di bawah ini dengan aplikasi e-wallet Anda.</p>
                        <!-- Simulated QR Code image -->
                        <div class="p-2 bg-white d-inline-block border shadow-sm rounded mb-2">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=usahain-premium-subscription" alt="Simulated QRIS" class="img-fluid" style="width: 160px; height: 160px;">
                        </div>
                        <span class="d-block small text-secondary">Merchant: <strong>USAHAIN PAY</strong></span>
                    </div>
                    <!-- Virtual Account -->
                    <div class="tab-pane fade" id="va-payment" role="tabpanel">
                        <p class="small text-muted mb-3">Lakukan transfer ke nomor Virtual Account Bank Mandiri berikut:</p>
                        <div class="input-group mb-2">
                            <input type="text" class="form-control font-monospace fw-bold text-center bg-white" value="8891280812345678" readonly id="vaNumberInput">
                            <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText('8891280812345678'); alert('Nomor VA berhasil disalin!');">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>
                        <span class="d-block small text-secondary text-center">Nama VA: <strong>USAHAIN - <?= esc($tenant['business_name']) ?></strong></span>
                    </div>
                </div>

                <!-- Real Form to submit -->
                <form action="/billing/upgrade" method="POST" class="mt-4" id="upgradeForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="plan" id="formPlanInput">
                    <input type="hidden" name="duration" id="formDurationInput" value="1">
                    
                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-lg shadow-sm" style="border-radius: 10px;">
                        <i class="fas fa-check-circle me-1"></i> Simulasikan Pembayaran Sukses
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-all {
        transition: all 0.3s ease;
    }
    .hover-translate-y:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.155)!important;
    }
</style>

<!-- Script to handle calculation of price discount dynamically -->
<script>
    $(document).ready(function() {
        let selectedPlan = '';
        let basePrice = 0;

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        function calculateFinalPrice() {
            const duration = parseInt($('#durationSelect').val());
            let rawTotal = basePrice * duration;
            let finalPrice = rawTotal;

            if (duration === 6) {
                finalPrice = rawTotal * 0.90; // 10% discount
            } else if (duration === 12) {
                finalPrice = rawTotal * 0.80; // 20% discount
            }

            $('#modalTotalPrice').text(formatRupiah(finalPrice));
            $('#formDurationInput').val(duration);
        }

        $('.open-pay-modal').on('click', function() {
            selectedPlan = $(this).data('plan');
            const planName = $(this).data('plan-name');
            basePrice = parseFloat($(this).data('price'));

            $('#modalPlanName').text(planName);
            $('#formPlanInput').val(selectedPlan);
            $('#durationSelect').val('1'); // reset to 1 month
            
            calculateFinalPrice();

            $('#paymentModal').modal('show');
        });

        $('#durationSelect').on('change', function() {
            calculateFinalPrice();
        });
    });
</script>
<?= $this->endSection() ?>
