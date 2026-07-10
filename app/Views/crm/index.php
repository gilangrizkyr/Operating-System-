<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0">Kelola basis data pelanggan Anda, akumulasi loyalitas poin belanja, dan dorong transaksi berulang.</p>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px;">
            <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Summary Widgets -->
    <div class="row g-3 mb-4">
        <!-- Total Customers Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block mb-1">Total Pelanggan Terdaftar</span>
                        <h4 class="fw-bold text-dark font-monospace mb-0"><?= number_format($totalCustomers, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <!-- Avg Points Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3 me-3">
                        <i class="fas fa-star fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block mb-1">Rata-rata Poin Loyalitas</span>
                        <h4 class="fw-bold text-dark font-monospace mb-0"><?= esc($avgPoints) ?> pts</h4>
                    </div>
                </div>
            </div>
        </div>
        <!-- Top Customer Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 me-3">
                        <i class="fas fa-trophy fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block mb-1">Pelanggan Terloyal</span>
                        <h6 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 200px;"><?= esc($topCustomer) ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Grid Area -->
    <div class="row g-4">
        <!-- Customers Table (Left Panel) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="fas fa-address-book text-secondary me-2"></i> Database Pelanggan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Pelanggan</th>
                                    <th>No. Telepon</th>
                                    <th>Email</th>
                                    <th>Poin Loyalitas</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($customers)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-secondary">Belum ada pelanggan terdaftar.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($customers as $c): ?>
                                        <tr>
                                            <td class="fw-bold text-dark"><?= esc($c['name']) ?></td>
                                            <td><span class="font-monospace text-secondary"><?= esc($c['phone']) ?></span></td>
                                            <td><?= esc($c['email'] ?: '-') ?></td>
                                            <td>
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 fw-bold font-monospace fs-7">
                                                    <i class="fas fa-star me-1 text-warning"></i> <?= esc($c['points']) ?> Poin
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <!-- History Button -->
                                                <button class="btn btn-outline-primary btn-sm me-1 btn-view-history"
                                                        data-id="<?= esc($c['id']) ?>"
                                                        title="Riwayat Belanja">
                                                    <i class="fas fa-history"></i>
                                                </button>
                                                <!-- Add Points Button -->
                                                <button class="btn btn-outline-warning btn-sm me-1 btn-adjust-points"
                                                        data-id="<?= esc($c['id']) ?>"
                                                        data-name="<?= esc($c['name']) ?>"
                                                        data-points="<?= esc($c['points']) ?>"
                                                        title="Sesuaikan Poin">
                                                    <i class="fas fa-plus"></i><i class="fas fa-star small"></i>
                                                </button>
                                                <!-- Edit Profile Button -->
                                                <button class="btn btn-outline-secondary btn-sm me-1 btn-edit-customer"
                                                        data-id="<?= esc($c['id']) ?>"
                                                        data-name="<?= esc($c['name']) ?>"
                                                        data-phone="<?= esc($c['phone']) ?>"
                                                        data-email="<?= esc($c['email']) ?>"
                                                        data-points="<?= esc($c['points']) ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="/crm/delete/<?= esc($c['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data pelanggan ini?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Customer Form (Right Panel) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4" id="formTitle"><i class="fas fa-user-plus text-primary me-2"></i> Tambah Pelanggan</h5>
                    
                    <form action="/crm/save" method="POST" id="customerForm">
                        <input type="hidden" name="id" id="custId">

                        <div class="mb-3">
                            <label for="custName" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" name="name" id="custName" required placeholder="Contoh: Budi Santoso">
                        </div>

                        <div class="mb-3">
                            <label for="custPhone" class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                            <input type="text" class="form-control font-monospace" name="phone" id="custPhone" required placeholder="Contoh: 08123456789">
                        </div>

                        <div class="mb-3">
                            <label for="custEmail" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="email" id="custEmail" placeholder="Contoh: budi@gmail.com">
                        </div>

                        <div class="mb-4" id="groupInitialPoints">
                            <label for="custPoints" class="form-label fw-semibold">Poin Awal</label>
                            <input type="number" class="form-control font-monospace" name="points" id="custPoints" value="0">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-secondary w-50" id="btnCancelEdit" style="display: none;" onclick="resetCustomerForm()">Batal</button>
                            <button type="submit" class="btn btn-primary w-100" id="btnSubmitForm">Simpan Profil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: ADJUST POINTS -->
<div class="modal fade" id="modalAdjustPoints" tabindex="-1" aria-labelledby="modalAdjustPointsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalAdjustPointsLabel">Sesuaikan Poin Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/crm/points/adjust" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="adjustCustId">
                    
                    <p class="mb-3">Pelanggan: <span class="fw-bold text-dark" id="adjustCustName">-</span></p>
                    <p class="mb-4">Poin Saat Ini: <span class="badge bg-secondary font-monospace" id="adjustCustPoints">0</span></p>
                    
                    <div class="mb-3">
                        <label for="pointsToAdd" class="form-label fw-semibold">Tambahkan / Kurangi Poin</label>
                        <input type="number" class="form-control font-monospace" name="points_to_add" id="pointsToAdd" required placeholder="Contoh: 50 untuk nambah, -20 untuk kurangi">
                        <small class="text-muted mt-1 d-block">Masukkan angka positif untuk menambahkan poin, atau angka negatif untuk memotong poin belanja.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-bold">Perbarui Poin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: CUSTOMER PURCHASE HISTORY -->
<div class="modal fade" id="modalCustomerHistory" tabindex="-1" aria-labelledby="modalCustomerHistoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="modalCustomerHistoryLabel"><i class="fas fa-history me-2"></i> Riwayat Belanja Pelanggan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-1" id="historyCustName">-</h6>
                        <span class="text-secondary small" id="historyCustContact">-</span>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 fw-bold font-monospace" id="historyCustPoints">
                        0 Poin
                    </span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Outlet</th>
                                <th>Pembayaran</th>
                                <th class="text-end">Total Belanja</th>
                            </tr>
                        </thead>
                        <tbody id="historyTableBody">
                            <!-- Populated dynamically via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function resetCustomerForm() {
        $('#custId').val('');
        $('#custName').val('');
        $('#custPhone').val('');
        $('#custEmail').val('');
        $('#custPoints').val('0');
        
        $('#groupInitialPoints').show();
        $('#formTitle').html('<i class="fas fa-user-plus text-primary me-2"></i> Tambah Pelanggan');
        $('#btnSubmitForm').text('Simpan Profil');
        $('#btnCancelEdit').hide();
    }

    $(document).ready(function() {
        // Edit Customer Profile
        $('.btn-edit-customer').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const phone = $(this).data('phone');
            const email = $(this).data('email');
            const points = $(this).data('points');

            $('#custId').val(id);
            $('#custName').val(name);
            $('#custPhone').val(phone);
            $('#custEmail').val(email);
            $('#custPoints').val(points);

            $('#groupInitialPoints').hide(); // hide initial points on edit to avoid accidental change
            $('#formTitle').html('<i class="fas fa-edit text-warning me-2"></i> Edit Profil');
            $('#btnSubmitForm').text('Simpan Perubahan');
            $('#btnCancelEdit').show();
        });

        // Adjust Points Modal Click
        $('.btn-adjust-points').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const points = $(this).data('points');

            $('#adjustCustId').val(id);
            $('#adjustCustName').text(name);
            $('#adjustCustPoints').text(points);
            $('#pointsToAdd').val('');

            $('#modalAdjustPoints').modal('show');
        });

        // View Customer Purchase History
        $('.btn-view-history').on('click', function() {
            const id = $(this).data('id');
            
            // Clear prior contents
            $('#historyCustName').text('Memuat...');
            $('#historyCustContact').text('');
            $('#historyCustPoints').text('0 Poin');
            $('#historyTableBody').html('<tr><td colspan="5" class="text-center py-3"><i class="fas fa-spinner fa-spin me-2"></i>Mengambil data riwayat...</td></tr>');
            
            $('#modalCustomerHistory').modal('show');

            $.ajax({
                url: '/crm/history/' + id,
                method: 'GET',
                success: function(res) {
                    if (res.success) {
                        $('#historyCustName').text(res.customer.name);
                        $('#historyCustContact').text((res.customer.phone || '') + ' | ' + (res.customer.email || ''));
                        $('#historyCustPoints').text(res.customer.points + ' Poin');
                        
                        const tbody = $('#historyTableBody');
                        tbody.empty();
                        
                        if (res.transactions.length === 0) {
                            tbody.append('<tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada riwayat transaksi belanja.</td></tr>');
                        } else {
                            res.transactions.forEach(tx => {
                                const formattedDate = new Date(tx.created_at).toLocaleDateString('id-ID', {
                                    year: 'numeric', month: 'short', day: 'numeric',
                                    hour: '2-digit', minute: '2-digit'
                                });
                                const totalFormatted = 'Rp ' + parseFloat(tx.grand_total).toLocaleString('id-ID', { minimumFractionDigits: 0 });
                                const row = `
                                    <tr>
                                        <td><span class="fw-bold font-monospace">${tx.invoice_number}</span></td>
                                        <td><small>${formattedDate}</small></td>
                                        <td>${tx.outlet_name || 'Outlet Utama'}</td>
                                        <td><span class="badge bg-secondary text-uppercase">${tx.payment_method}</span></td>
                                        <td class="text-end fw-bold font-monospace text-primary">${totalFormatted}</td>
                                    </tr>
                                `;
                                tbody.append(row);
                            });
                        }
                    } else {
                        $('#historyTableBody').html('<tr><td colspan="5" class="text-center text-danger py-3">Gagal mengambil riwayat transaksi.</td></tr>');
                    }
                },
                error: function() {
                    $('#historyTableBody').html('<tr><td colspan="5" class="text-center text-danger py-3">Koneksi error. Gagal memuat riwayat.</td></tr>');
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>
