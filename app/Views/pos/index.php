<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    /* POS Layout Styles */
    .pos-container {
        height: calc(100vh - 120px);
        display: flex;
        gap: 20px;
    }
    .pos-cart-panel {
        width: 38%;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }
    .pos-product-panel {
        width: 62%;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .cart-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        background-color: #f8fafc;
    }
    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 15px 20px;
    }
    .cart-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .cart-item-details {
        flex: 1;
        padding-right: 10px;
    }
    .cart-item-qty {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cart-footer {
        padding: 20px;
        border-top: 1px solid #f1f5f9;
        background-color: #f8fafc;
    }
    .product-grid-container {
        flex: 1;
        overflow-y: auto;
        padding: 5px;
    }
    .product-card {
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        background: #fff;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        border-color: #0ea5e9;
    }
    .product-img-placeholder {
        height: 120px;
        background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 2rem;
    }
    .category-pill {
        cursor: pointer;
        padding: 8px 16px;
        border-radius: 20px;
        background-color: #e2e8f0;
        color: #475569;
        font-weight: 500;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .category-pill.active {
        background-color: #0ea5e9;
        color: #ffffff;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #475569;
        transition: background 0.2s;
    }
    .qty-btn:hover {
        background-color: #f1f5f9;
        color: #000;
    }
</style>

<?php if (!$activeShift): ?>
<!-- VIEW 1: SHIFT CLOSED (MUST OPEN SHIFT FIRST) -->
<div class="row justify-content-center pt-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 mt-4" style="border-radius: 16px;">
            <div class="card-body p-5 text-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-4 d-inline-block mb-4 fs-1">
                    <i class="fas fa-cash-register"></i>
                </div>
                <h3 class="fw-bold text-dark">Shift Kasir Belum Dibuka</h3>
                <p class="text-secondary mb-4">Untuk mulai melayani transaksi penjualan di kasir, silakan pilih cabang outlet Anda dan masukkan saldo awal laci kasir.</p>
                
                <form id="formOpenShift">
                    <div class="text-start mb-3">
                        <label for="selectOutlet" class="form-label fw-semibold">Pilih Cabang / Outlet</label>
                        <select class="form-select" id="selectOutlet" required>
                            <?php foreach ($outlets as $outlet): ?>
                                <option value="<?= esc($outlet['id']) ?>" data-tax="<?= $outlet['tax_percentage'] ?>" data-service="<?= $outlet['service_charge_percentage'] ?>">
                                    <?= esc($outlet['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="text-start mb-4">
                        <label for="cashStart" class="form-label fw-semibold">Saldo Awal Kasir (Rupiah)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-secondary">Rp</span>
                            <input type="number" class="form-control" id="cashStart" placeholder="Contoh: 200000" min="0" required value="100000">
                        </div>
                        <small class="text-muted">Masukkan modal uang tunai awal dalam laci.</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3">
                        <i class="fas fa-play me-2"></i> Buka Shift Kasir
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php else: ?>

<!-- VIEW 2: SHIFT OPEN (POS WORKING VIEW) -->
<div class="pos-container">
    
    <!-- LEFT PANEL: CART & CHECKOUT -->
    <div class="pos-cart-panel">
        <div class="cart-header d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-success text-white mb-1"><i class="fas fa-check-circle me-1"></i> Shift Aktif</span>
                <h6 class="mb-0 fw-bold text-dark" id="currentOutletName">Memuat...</h6>
            </div>
            <button class="btn btn-outline-danger btn-sm rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#modalCloseShift">
                <i class="fas fa-sign-out-alt me-1"></i> Tutup Shift
            </button>
        </div>

        <!-- Cart Items (Dynamic) -->
        <div class="cart-items" id="cartItemsList">
            <!-- Empty Cart State -->
            <div class="text-center py-5 text-muted" id="emptyCartMessage">
                <i class="fas fa-shopping-cart fs-1 mb-3 opacity-25"></i>
                <p class="mb-0">Keranjang belanja kosong.</p>
                <small>Klik produk di sebelah kanan untuk menambahkan.</small>
            </div>
        </div>

        <!-- Cart Calculation Footer -->
        <div class="cart-footer">
            <div class="mb-3">
                <label for="selectCustomer" class="form-label text-secondary small fw-semibold">Pelanggan (Loyalitas Poin)</label>
                <select class="form-select form-select-sm" id="selectCustomer">
                    <option value="">-- Pelanggan Umum --</option>
                    <?php foreach ($customers as $cust): ?>
                        <option value="<?= esc($cust['id']) ?>"><?= esc($cust['name']) ?> (<?= esc($cust['points']) ?> Poin)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span class="text-secondary">Subtotal</span>
                <span class="fw-semibold text-dark" id="calcSubtotal">Rp 0</span>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-secondary">Diskon</span>
                <div style="width: 100px;">
                    <div class="input-group input-group-sm">
                        <input type="number" class="form-control text-end" id="inputDiscount" min="0" max="100" value="0">
                        <span class="input-group-text bg-transparent">%</span>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span class="text-secondary">Pajak (<span id="taxLabel">10</span>%)</span>
                <span class="fw-semibold text-dark" id="calcTax">Rp 0</span>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-secondary">Service Charge (<span id="serviceLabel">0</span>%)</span>
                <span class="fw-semibold text-dark" id="calcService">Rp 0</span>
            </div>

            <div class="d-flex justify-content-between border-top pt-3 mb-4">
                <h5 class="fw-bold text-dark mb-0">Total Tagihan</h5>
                <h5 class="fw-bold text-primary mb-0" id="calcTotal">Rp 0</h5>
            </div>

            <button class="btn btn-primary w-100 py-3 fw-bold rounded-3" id="btnPay" disabled>
                <i class="fas fa-money-bill-wave me-2"></i> Proses Pembayaran
            </button>
        </div>
    </div>

    <!-- RIGHT PANEL: PRODUCTS GRID -->
    <div class="pos-product-panel">
        
        <!-- Search & Categories -->
        <div class="mb-3">
            <div class="row g-2 align-items-center mb-3">
                <div class="col">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-secondary"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchProduct" placeholder="Cari nama produk...">
                    </div>
                </div>
            </div>

            <!-- Categories Tabs -->
            <div class="d-flex gap-2 overflow-x-auto pb-2">
                <span class="category-pill active" data-category="all">Semua Menu</span>
                <?php foreach ($categories as $cat): ?>
                    <span class="category-pill" data-category="<?= esc($cat) ?>"><?= esc($cat) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="product-grid-container">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3" id="productGrid">
                <?php foreach ($products as $prod): ?>
                    <div class="col product-item" data-id="<?= esc($prod['id']) ?>" data-name="<?= esc($prod['name']) ?>" data-price="<?= esc($prod['price']) ?>" data-category="<?= esc($prod['category'] ?? '') ?>">
                        <div class="card h-100 product-card">
                            <div class="product-img-placeholder">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <div class="card-body p-3">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary small mb-1"><?= esc($prod['category'] ?? 'General') ?></span>
                                <h6 class="fw-bold text-dark mb-1 text-truncate"><?= esc($prod['name']) ?></h6>
                                <p class="text-primary fw-bold font-monospace mb-0 small">Rp <?= number_format($prod['price'], 0, ',', '.') ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

</div>

<!-- MODAL 1: CHECKOUT / PAYMENT -->
<div class="modal fade" id="modalPayment" tabindex="-1" aria-labelledby="modalPaymentLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="modalPaymentLabel"><i class="fas fa-cash-register me-2"></i> Pembayaran Kasir</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <span class="text-secondary text-uppercase small fw-bold">Jumlah Tagihan</span>
                    <h2 class="fw-bold text-dark mt-1" id="payModalTotal">Rp 0</h2>
                </div>

                <form id="formCheckout">
                    <div class="mb-3">
                        <label for="payMethod" class="form-label fw-semibold">Metode Pembayaran Utama</label>
                        <select class="form-select form-select-lg" id="payMethod" required>
                            <option value="cash">Uang Tunai (Cash)</option>
                            <option value="qris">QRIS (Digital QR)</option>
                            <option value="debit">Kartu Debit</option>
                            <option value="credit">Kartu Kredit</option>
                            <option value="transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Split Payment Toggle -->
                    <div class="mb-3 border rounded p-3 bg-light bg-opacity-50">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="toggleSplitPayment">
                            <label class="form-check-label fw-semibold" for="toggleSplitPayment">Aktifkan Bayar Terpisah (Split Payment)</label>
                        </div>
                        <div id="splitPaymentFields" style="display: none;">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="splitCashAmount" class="form-label small fw-semibold text-secondary">Tunai (Cash)</label>
                                    <input type="number" class="form-control form-control-sm font-monospace" id="splitCashAmount" value="0" min="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="splitDigitalAmount" class="form-label small fw-semibold text-secondary">Nontunai (Digital/Kartu)</label>
                                    <input type="number" class="form-control form-control-sm font-monospace" id="splitDigitalAmount" value="0" readonly>
                                </div>
                            </div>
                            <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">Metode pembayaran utama akan digunakan untuk porsi Nontunai.</small>
                        </div>
                    </div>

                    <div class="mb-3" id="groupAmountPaid">
                        <label for="payAmount" class="form-label fw-semibold">Uang Diterima (Nominal)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" class="form-control font-monospace fw-bold" id="payAmount" placeholder="Contoh: 100000" min="0" required>
                        </div>
                        
                        <!-- Quick cash buttons -->
                        <div class="d-flex gap-2 mt-2" id="quickCashContainer">
                            <!-- Populated dynamically via JS -->
                        </div>
                    </div>

                    <!-- Change / Kembalian -->
                    <div class="bg-light p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center" id="groupChange">
                        <span class="text-secondary fw-semibold">Kembalian</span>
                        <h4 class="fw-bold text-dark mb-0 font-monospace" id="payChange">Rp 0</h4>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg py-3 fw-bold rounded-3" id="btnSubmitCheckout">
                            <i class="fas fa-check me-1"></i> Selesaikan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: STRUK BELANJA THERMAL (58MM/80MM PRINT PREVIEW) -->
<div class="modal fade" id="modalThermalReceipt" tabindex="-1" aria-labelledby="modalThermalReceiptLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 350px;">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalThermalReceiptLabel"><i class="fas fa-print me-2"></i> Struk Belanja</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <!-- Receipt Paper Printable Area -->
                <div class="bg-white p-3 shadow-sm text-dark font-monospace" id="receiptPrintableArea" style="font-size: 0.8rem; line-height: 1.3;">
                    <div class="text-center mb-3">
                        <h6 class="fw-bold mb-0 text-uppercase" style="font-size: 1rem;" id="receiptBusinessName">USAHAIN</h6>
                        <small class="d-block" id="receiptOutletName">Outlet Cabang</small>
                        <small class="d-block text-secondary" style="font-size: 0.7rem;">SaaS OS UMKM Terpadu</small>
                        <div class="border-bottom my-2"></div>
                    </div>
                    
                    <div class="mb-2" style="font-size: 0.75rem;">
                        <div>No. Inv: <span class="fw-bold" id="receiptInvoice">-</span></div>
                        <div>Tgl: <span id="receiptDate">-</span></div>
                        <div>Kasir: <span id="receiptCashier">-</span></div>
                        <div>Pelanggan: <span id="receiptCustomerName">Umum</span></div>
                    </div>
                    
                    <div class="border-bottom border-dashed my-2"></div>
                    
                    <!-- Items -->
                    <div id="receiptItemsContainer" class="mb-2">
                        <!-- Populated dynamically via JS -->
                    </div>
                    
                    <div class="border-bottom border-dashed my-2"></div>
                    
                    <!-- Calculation Summary -->
                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span id="receiptSubtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between" id="receiptDiscountRow">
                        <span>Diskon:</span>
                        <span id="receiptDiscount">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Pajak:</span>
                        <span id="receiptTax">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Service:</span>
                        <span id="receiptService">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold border-top pt-1 mt-1">
                        <span>Grand Total:</span>
                        <span id="receiptGrandTotal">Rp 0</span>
                    </div>
                    
                    <div class="border-bottom border-dashed my-2"></div>
                    
                    <div class="d-flex justify-content-between">
                        <span>Bayar (<span id="receiptPayMethod" class="text-uppercase">CASH</span>):</span>
                        <span id="receiptPaid">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Kembalian:</span>
                        <span id="receiptChange">Rp 0</span>
                    </div>
                    
                    <div class="border-top border-dashed pt-2 mt-2 text-center" id="receiptLoyaltyPointsContainer" style="display: none;">
                        <span class="badge bg-warning bg-opacity-10 text-dark px-2 py-1" style="font-size: 0.7rem;">
                            Loyalty Poin: <span class="fw-bold" id="receiptPointsEarned">+0</span> Poin Baru
                        </span>
                    </div>
                    
                    <div class="mt-4 text-center" style="font-size: 0.7rem;">
                        <p class="mb-0">Terima kasih atas kunjungan Anda!</p>
                        <small class="text-muted">Struk digital dikirim via WhatsApp</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-top-0 d-flex gap-2">
                <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-dark w-50 fw-bold" onclick="printThermalReceipt()">
                    <i class="fas fa-print me-1"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Special CSS for Thermal Print layout only when print mode is active -->
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #receiptPrintableArea, #receiptPrintableArea * {
            visibility: visible;
        }
        #receiptPrintableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
        }
        .modal, .modal-backdrop {
            display: none !important;
        }
    }
</style>

<!-- MODAL 2: CLOSE SHIFT -->
<div class="modal fade" id="modalCloseShift" tabindex="-1" aria-labelledby="modalCloseShiftLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold" id="modalCloseShiftLabel"><i class="fas fa-power-off me-2"></i> Tutup Shift Kasir</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary">Sebelum menutup shift, harap hitung jumlah uang tunai fisik yang ada di dalam laci kasir.</p>
                
                <div class="bg-light p-3 rounded-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Modal Awal:</span>
                        <span class="fw-bold text-dark font-monospace" id="closeShiftCashStart">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Penjualan Tunai (Sistem):</span>
                        <span class="fw-bold text-dark font-monospace" id="closeShiftCashSales">Rp 0</span>
                    </div>
                </div>

                <form id="formCloseShift">
                    <div class="mb-4">
                        <label for="closeShiftCashActual" class="form-label fw-semibold">Uang Tunai Aktual di Laci</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light text-secondary">Rp</span>
                            <input type="number" class="form-control font-monospace fw-bold" id="closeShiftCashActual" placeholder="Contoh: 350000" min="0" required>
                        </div>
                        <small class="text-muted">Masukkan nominal seluruh uang tunai fisik saat ini.</small>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-danger btn-lg py-3 fw-bold rounded-3">
                            <i class="fas fa-lock me-1"></i> Tutup & Simpan Laporan Shift
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- CLIENT JAVASCRIPT IN THE FOOTER -->
<script>
    // Injected outlet configs/active shift
    const activeShift = <?= $activeShift ? json_encode($activeShift) : 'null' ?>;
    const outletsList = <?= json_encode($outlets) ?>;
    
    let currentOutlet = null;
    let cart = [];
    let taxPercentage = 10.00;
    let servicePercentage = 0.00;
    let totalBill = 0;

    $(document).ready(function() {
        // ---- 1. INITIAL STATE CHECKS ----
        if (activeShift) {
            // Find outlet config
            currentOutlet = outletsList.find(o => o.id === activeShift.outlet_id);
            if (currentOutlet) {
                taxPercentage = parseFloat(currentOutlet.tax_percentage);
                servicePercentage = parseFloat(currentOutlet.service_charge_percentage);
                $('#currentOutletName').text(currentOutlet.name);
                $('#taxLabel').text(taxPercentage);
                $('#serviceLabel').text(servicePercentage);
            }
            updateCloseShiftModalData();
        }

        // ---- 2. OPEN SHIFT HANDLER ----
        $('#formOpenShift').on('submit', function(e) {
            e.preventDefault();
            const outletId = $('#selectOutlet').val();
            const cashStart = $('#cashStart').val();

            $.ajax({
                url: '/api/v1/pos/shift/open',
                method: 'POST',
                data: {
                    outlet_id: outletId,
                    cash_start: cashStart
                },
                success: function(res) {
                    if (res.success) {
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert('Gagal membuka shift: ' + res.message);
                    }
                },
                error: function(xhr) {
                    const res = xhr.responseJSON;
                    alert('Gagal membuka shift: ' + (res ? res.message : 'Koneksi error'));
                }
            });
        });

        // ---- 3. ADD TO CART ----
        $('.product-item').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const price = parseFloat($(this).data('price'));

            // Check if item already exists in cart
            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            renderCart();
        });

        // ---- 4. CART RENDERING & CALCULATIONS ----
        function renderCart() {
            const list = $('#cartItemsList');
            list.empty();

            if (cart.length === 0) {
                $('#emptyCartMessage').show();
                $('#btnPay').prop('disabled', true);
                $('#calcSubtotal').text('Rp 0');
                $('#calcTax').text('Rp 0');
                $('#calcService').text('Rp 0');
                $('#calcTotal').text('Rp 0');
                return;
            }

            $('#emptyCartMessage').hide();
            $('#btnPay').prop('disabled', false);

            let subtotal = 0;
            cart.forEach((item, idx) => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;

                const row = `
                    <div class="cart-item-row">
                        <div class="cart-item-details">
                            <h6 class="mb-0 fw-semibold text-dark text-truncate">${item.name}</h6>
                            <small class="text-primary font-monospace">${formatRupiah(item.price)}</small>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="cart-item-qty">
                                <button type="button" class="qty-btn btn-minus" data-idx="${idx}">-</button>
                                <span class="fw-semibold px-1 font-monospace" style="min-width: 20px; text-align: center;">${item.quantity}</span>
                                <button type="button" class="qty-btn btn-plus" data-idx="${idx}">+</button>
                            </div>
                            <span class="fw-bold text-dark font-monospace" style="min-width: 80px; text-align: right;">${formatRupiah(itemTotal)}</span>
                            <button type="button" class="btn btn-link text-danger p-0 ms-2 btn-delete-item" data-idx="${idx}">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                `;
                list.append(row);
            });

            // Calculations
            const discPercent = parseFloat($('#inputDiscount').val()) || 0;
            const discountAmount = subtotal * (discPercent / 100);
            const afterDiscount = subtotal - discountAmount;

            const taxAmount = afterDiscount * (taxPercentage / 100);
            const serviceAmount = afterDiscount * (servicePercentage / 100);
            totalBill = afterDiscount + taxAmount + serviceAmount;

            $('#calcSubtotal').text(formatRupiah(subtotal));
            $('#calcTax').text(formatRupiah(taxAmount));
            $('#calcService').text(formatRupiah(serviceAmount));
            $('#calcTotal').text(formatRupiah(totalBill));
        }

        // Cart Actions (plus/minus/delete)
        $(document).on('click', '.btn-plus', function() {
            const idx = $(this).data('idx');
            cart[idx].quantity += 1;
            renderCart();
        });

        $(document).on('click', '.btn-minus', function() {
            const idx = $(this).data('idx');
            if (cart[idx].quantity > 1) {
                cart[idx].quantity -= 1;
            } else {
                cart.splice(idx, 1);
            }
            renderCart();
        });

        $(document).on('click', '.btn-delete-item', function() {
            const idx = $(this).data('idx');
            cart.splice(idx, 1);
            renderCart();
        });

        $('#inputDiscount').on('input', function() {
            renderCart();
        });

        // ---- 5. PRODUCT FILTERS & SEARCH ----
        // Category Pills
        $('.category-pill').on('click', function() {
            $('.category-pill').removeClass('active');
            $(this).addClass('active');

            const cat = $(this).data('category');
            filterProducts(cat, $('#searchProduct').val());
        });

        // Real-time Search
        $('#searchProduct').on('keyup', function() {
            const cat = $('.category-pill.active').data('category');
            filterProducts(cat, $(this).val());
        });

        function filterProducts(category, search) {
            search = search.toLowerCase();
            $('.product-item').each(function() {
                const prodCat = $(this).data('category');
                const name = $(this).data('name').toLowerCase();

                const catMatch = (category === 'all' || prodCat == category);
                const searchMatch = (name.includes(search));

                if (catMatch && searchMatch) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }

        // ---- 6. CHECKOUT / PAYMENT FORM ----
        $('#btnPay').on('click', function() {
            $('#payModalTotal').text(formatRupiah(totalBill));
            $('#payAmount').val(Math.ceil(totalBill / 1000) * 1000); // round up to nearest 1000
            calculateChange();

            // Populate quick cash buttons
            const quickContainer = $('#quickCashContainer');
            quickContainer.empty();
            const roundedTotal = Math.ceil(totalBill / 1000) * 1000;
            const values = [roundedTotal, roundedTotal + 10000, roundedTotal + 20000, roundedTotal + 50000];
            
            // Remove duplicates
            const uniqueValues = [...new Set(values)];
            uniqueValues.forEach(val => {
                quickContainer.append(`<button type="button" class="btn btn-outline-secondary btn-sm flex-fill btn-quick-cash" data-val="${val}">${formatRupiah(val)}</button>`);
            });

            $('#modalPayment').modal('show');
        });

        // Split Payment Toggle & Fields Handler
        $('#toggleSplitPayment').on('change', function() {
            if ($(this).is(':checked')) {
                $('#splitPaymentFields').show();
                $('#groupAmountPaid').hide();
                $('#groupChange').hide();
                $('#payAmount').prop('required', false);
                
                // Set default cash portion
                const halfTotal = Math.floor(totalBill / 2);
                $('#splitCashAmount').val(halfTotal);
                calculateSplitAmounts();
            } else {
                $('#splitPaymentFields').hide();
                $('#groupAmountPaid').show();
                $('#groupChange').show();
                $('#payAmount').prop('required', $('#payMethod').val() === 'cash');
                $('#payAmount').val(Math.ceil(totalBill / 1000) * 1000);
                calculateChange();
            }
        });

        $('#splitCashAmount').on('input', function() {
            calculateSplitAmounts();
        });

        function calculateSplitAmounts() {
            const cashVal = parseFloat($('#splitCashAmount').val()) || 0;
            if (cashVal > totalBill) {
                $('#splitCashAmount').val(totalBill);
                $('#splitDigitalAmount').val(0);
            } else {
                $('#splitDigitalAmount').val(totalBill - cashVal);
            }
        }

        $('#payMethod').on('change', function() {
            const method = $(this).val();
            if ($('#toggleSplitPayment').is(':checked')) {
                // If split payment is on, digital method is chosen, cash portion is entered
                return;
            }
            if (method === 'cash') {
                $('#groupAmountPaid').show();
                $('#groupChange').show();
                $('#payAmount').prop('required', true);
            } else {
                $('#groupAmountPaid').hide();
                $('#groupChange').hide();
                $('#payAmount').prop('required', false);
                $('#payAmount').val(totalBill);
                calculateChange();
            }
        });

        $('#payAmount').on('input', function() {
            calculateChange();
        });

        $(document).on('click', '.btn-quick-cash', function() {
            const val = $(this).data('val');
            $('#payAmount').val(val);
            calculateChange();
        });

        function calculateChange() {
            const amountPaid = parseFloat($('#payAmount').val()) || 0;
            const change = amountPaid - totalBill;
            $('#payChange').text(formatRupiah(change >= 0 ? change : 0));
        }

        $('#formCheckout').on('submit', function(e) {
            e.preventDefault();
            
            const isSplit = $('#toggleSplitPayment').is(':checked');
            let method = $('#payMethod').val();
            let amountPaid = parseFloat($('#payAmount').val()) || 0;
            let cashPortion = 0;

            if (isSplit) {
                const cashVal = parseFloat($('#splitCashAmount').val()) || 0;
                const digitalVal = parseFloat($('#splitDigitalAmount').val()) || 0;
                
                if (method === 'cash') {
                    alert('Untuk pembayaran terpisah, silakan pilih metode utama Nontunai (QRIS/Debit/Kredit/Transfer).');
                    return;
                }
                amountPaid = cashVal + digitalVal;
                cashPortion = cashVal;
            } else {
                if (method === 'cash') {
                    if (amountPaid < totalBill) {
                        alert('Uang tunai yang diterima kurang dari total tagihan.');
                        return;
                    }
                    cashPortion = totalBill; // Full cash
                } else {
                    amountPaid = totalBill;
                    cashPortion = 0;
                }
            }

            const customerId = $('#selectCustomer').val();
            const customerNameSelected = $('#selectCustomer option:selected').text();

            // Map cart to items format: [ { product_id, quantity, notes } ]
            const checkoutItems = cart.map(item => ({
                product_id: item.id,
                quantity: item.quantity,
                notes: ''
            }));

            $('#btnSubmitCheckout').prop('disabled', true).text('Memproses...');

            $.ajax({
                url: '/api/v1/pos/transactions',
                method: 'POST',
                data: {
                    shift_id: activeShift.id,
                    outlet_id: activeShift.outlet_id,
                    items: JSON.stringify(checkoutItems),
                    payment_method: method,
                    amount_paid: amountPaid,
                    cash_portion: cashPortion,
                    customer_id: customerId,
                    discount: parseFloat($('#inputDiscount').val()) || 0
                },
                success: function(res) {
                    $('#modalPayment').modal('hide');
                    
                    // --- Populating Thermal Receipt Preview ---
                    $('#receiptInvoice').text(res.invoice_number);
                    $('#receiptDate').text(new Date().toLocaleString('id-ID'));
                    $('#receiptCashier').text('Owner/Kasir');
                    $('#receiptCustomerName').text(customerId ? customerNameSelected.split('(')[0].trim() : 'Umum');
                    
                    const receiptItemsList = $('#receiptItemsContainer');
                    receiptItemsList.empty();
                    
                    cart.forEach(item => {
                        const itemRow = `
                            <div class="d-flex justify-content-between">
                                <span style="max-width: 70%;">${item.name} x${item.quantity}</span>
                                <span>${formatRupiah(item.price * item.quantity)}</span>
                            </div>
                        `;
                        receiptItemsList.append(itemRow);
                    });
                    
                    const discPercent = parseFloat($('#inputDiscount').val()) || 0;
                    const subtotal = parseFloat($('#calcSubtotal').text().replace(/[^\d]/g, '')) || 0;
                    const discountAmount = subtotal * (discPercent / 100);
                    const afterDiscount = subtotal - discountAmount;
                    const taxAmount = afterDiscount * (taxPercentage / 100);
                    const serviceAmount = afterDiscount * (servicePercentage / 100);
                    
                    $('#receiptSubtotal').text(formatRupiah(subtotal));
                    $('#receiptDiscount').text(formatRupiah(discountAmount));
                    if (discountAmount > 0) {
                        $('#receiptDiscountRow').show();
                    } else {
                        $('#receiptDiscountRow').hide();
                    }
                    $('#receiptTax').text(formatRupiah(taxAmount));
                    $('#receiptService').text(formatRupiah(serviceAmount));
                    $('#receiptGrandTotal').text(formatRupiah(res.grand_total));
                    
                    if (isSplit) {
                        $('#receiptPayMethod').text('Split (' + method.toUpperCase() + ' + CASH)');
                        $('#receiptPaid').text(formatRupiah(amountPaid));
                        $('#receiptChange').text('Rp 0');
                    } else {
                        $('#receiptPayMethod').text(method);
                        $('#receiptPaid').text(formatRupiah(method === 'cash' ? amountPaid : res.grand_total));
                        $('#receiptChange').text(formatRupiah(method === 'cash' ? (amountPaid - res.grand_total) : 0));
                    }
                    
                    if (res.points_earned > 0) {
                        $('#receiptPointsEarned').text('+' + res.points_earned);
                        $('#receiptLoyaltyPointsContainer').show();
                    } else {
                        $('#receiptLoyaltyPointsContainer').hide();
                    }
                    
                    // Show Receipt Modal
                    $('#modalThermalReceipt').modal('show');
                    
                    // Reset cart
                    cart = [];
                    renderCart();
                    $('#formCheckout')[0].reset();
                    $('#selectCustomer').val('');
                    $('#toggleSplitPayment').prop('checked', false);
                    $('#splitPaymentFields').hide();
                    $('#groupAmountPaid').show();
                    $('#groupChange').show();
                    $('#btnSubmitCheckout').prop('disabled', false).html('<i class="fas fa-check me-1"></i> Selesaikan Transaksi');
                    
                    // Refresh expected cash in shift close modal
                    if (activeShift) {
                        $.ajax({
                            url: window.location.href,
                            success: function(html) {
                                const newActiveMatch = html.match(/const activeShift = (\{.*?\});/);
                                if (newActiveMatch) {
                                    const newShift = JSON.parse(newActiveMatch[1]);
                                    activeShift.cash_end_system = newShift.cash_end_system;
                                    updateCloseShiftModalData();
                                }
                            }
                        });
                    }
                },
                error: function(xhr) {
                    $('#btnSubmitCheckout').prop('disabled', false).html('<i class="fas fa-check me-1"></i> Selesaikan Transaksi');
                    const res = xhr.responseJSON;
                    alert('Checkout Gagal: ' + (res ? res.message : 'Koneksi error'));
                }
            });
        });

        // Print thermal function
        window.printThermalReceipt = function() {
            window.print();
        };

        // ---- 7. CLOSE SHIFT HANDLER ----
        function updateCloseShiftModalData() {
            if (!activeShift) return;
            $('#closeShiftCashStart').text(formatRupiah(parseFloat(activeShift.cash_start)));
            $('#closeShiftCashSales').text(formatRupiah(parseFloat(activeShift.cash_end_system)));
            // Pre-fill expected cash actual
            const expectedTotal = parseFloat(activeShift.cash_start) + parseFloat(activeShift.cash_end_system);
            $('#closeShiftCashActual').val(expectedTotal);
        }

        $('#formCloseShift').on('submit', function(e) {
            e.preventDefault();
            const actualCash = $('#closeShiftCashActual').val();

            $.ajax({
                url: '/api/v1/pos/shift/close',
                method: 'POST',
                data: {
                    shift_id: activeShift.id,
                    cash_end_actual: actualCash
                },
                success: function(res) {
                    if (res.success) {
                        $('#modalCloseShift').modal('hide');
                        alert('Shift Kasir Berhasil Ditutup!\nLaporan Ringkas:\n' +
                              'Modal Awal: ' + formatRupiah(res.data.cash_start) + '\n' +
                              'Penjualan Sistem: ' + formatRupiah(res.data.cash_end_system) + '\n' +
                              'Uang Aktual: ' + formatRupiah(res.data.cash_end_actual) + '\n' +
                              'Selisih (Discrepancy): ' + formatRupiah(res.data.discrepancy));
                        window.location.reload();
                    } else {
                        alert('Tutup shift gagal: ' + res.message);
                    }
                },
                error: function(xhr) {
                    const res = xhr.responseJSON;
                    alert('Tutup shift gagal: ' + (res ? res.message : 'Koneksi error'));
                }
            });
        });

        // ---- UTIL: FORMAT RUPIAH ----
        function formatRupiah(amount) {
            return 'Rp ' + parseFloat(amount).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        }
    });
</script>

<?php endif; ?>

<?= $this->endSection() ?>
