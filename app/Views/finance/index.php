<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0">Kelola pengeluaran kas operasional outlet dan dapatkan gambaran estimasi laba-rugi bisnis Anda.</p>
        </div>
        <div>
            <a href="/finance/profit-loss" class="btn btn-outline-primary fw-bold">
                <i class="fas fa-file-invoice-dollar me-2"></i> Laporan Laba Rugi
            </a>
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
        <!-- Revenue Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 me-3">
                        <i class="fas fa-wallet fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block mb-1">Total Pendapatan (Omzet)</span>
                        <h4 class="fw-bold text-dark font-monospace mb-0">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <!-- Expense Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3 me-3">
                        <i class="fas fa-file-invoice fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block mb-1">Total Pengeluaran Kas</span>
                        <h4 class="fw-bold text-dark font-monospace mb-0">Rp <?= number_format($totalExpenses, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <!-- Net Profit Card -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                        <i class="fas fa-hand-holding-usd fa-2x"></i>
                    </div>
                    <div>
                        <span class="text-secondary small d-block mb-1">Estimasi Laba Bersih</span>
                        <h4 class="fw-bold <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?> font-monospace mb-0">
                            Rp <?= number_format($netProfit, 0, ',', '.') ?>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row g-4">
        <!-- Expenses Table (Left Panel) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="fas fa-history text-secondary me-2"></i> Log Pengeluaran Kas</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Cabang/Outlet</th>
                                    <th>Deskripsi</th>
                                    <th>Nominal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($expenses)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-secondary">Belum ada catatan pengeluaran kas.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($expenses as $exp): ?>
                                        <tr>
                                            <td class="font-monospace"><?= esc($exp['date']) ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= esc($exp['category']) ?></span></td>
                                            <td><span class="fw-semibold text-secondary"><?= esc($exp['outlet_name'] ?: 'Semua Outlet') ?></span></td>
                                            <td><small class="text-muted"><?= esc($exp['description'] ?: '-') ?></small></td>
                                            <td class="font-monospace fw-bold text-danger">Rp <?= number_format($exp['amount'], 0, ',', '.') ?></td>
                                            <td class="text-end">
                                                <button class="btn btn-outline-secondary btn-sm me-1 btn-edit-expense"
                                                        data-id="<?= esc($exp['id']) ?>"
                                                        data-outlet="<?= esc($exp['outlet_id']) ?>"
                                                        data-category="<?= esc($exp['category']) ?>"
                                                        data-amount="<?= esc($exp['amount']) ?>"
                                                        data-date="<?= esc($exp['date']) ?>"
                                                        data-desc="<?= esc($exp['description']) ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="/finance/delete/<?= esc($exp['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus catatan pengeluaran ini?')">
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

        <!-- Add/Edit Expense Form (Right Panel) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4" id="formTitle"><i class="fas fa-plus-circle text-primary me-2"></i> Tambah Pengeluaran</h5>
                    
                    <form action="/finance/save" method="POST" id="expenseForm">
                        <input type="hidden" name="id" id="expId">

                        <div class="mb-3">
                            <label for="expOutletId" class="form-label fw-semibold">Pilih Outlet</label>
                            <select class="form-select" name="outlet_id" id="expOutletId" required>
                                <?php foreach ($outlets as $out): ?>
                                    <option value="<?= esc($out['id']) ?>"><?= esc($out['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="expCategory" class="form-label fw-semibold">Kategori Pengeluaran</label>
                            <select class="form-select" name="category" id="expCategory" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= esc($cat) ?>"><?= esc($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="expAmount" class="form-label fw-semibold">Jumlah Pengeluaran (Rp)</label>
                            <input type="number" class="form-control font-monospace" name="amount" id="expAmount" required placeholder="Contoh: 150000">
                        </div>

                        <div class="mb-3">
                            <label for="expDate" class="form-label fw-semibold">Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="date" id="expDate" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="mb-4">
                            <label for="expDesc" class="form-label fw-semibold">Keterangan / Detail Pengeluaran</label>
                            <textarea class="form-control" name="description" id="expDesc" rows="3" placeholder="Contoh: Bayar listrik bulanan cabang utama..."></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-secondary w-50" id="btnCancelEdit" style="display: none;" onclick="resetExpenseForm()">Batal</button>
                            <button type="submit" class="btn btn-primary w-100" id="btnSubmitForm">Simpan Catatan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function resetExpenseForm() {
        $('#expId').val('');
        $('#expOutletId').val($('#expOutletId option:first').val());
        $('#expCategory').val($('#expCategory option:first').val());
        $('#expAmount').val('');
        $('#expDate').val('<?= date('Y-m-d') ?>');
        $('#expDesc').val('');
        
        $('#formTitle').html('<i class="fas fa-plus-circle text-primary me-2"></i> Tambah Pengeluaran');
        $('#btnSubmitForm').text('Simpan Catatan');
        $('#btnCancelEdit').hide();
    }

    $(document).ready(function() {
        // Edit Expense Trigger
        $('.btn-edit-expense').on('click', function() {
            const id = $(this).data('id');
            const outlet = $(this).data('outlet');
            const category = $(this).data('category');
            const amount = $(this).data('amount');
            const date = $(this).data('date');
            const desc = $(this).data('desc');

            $('#expId').val(id);
            $('#expOutletId').val(outlet);
            $('#expCategory').val(category);
            $('#expAmount').val(amount);
            $('#expDate').val(date);
            $('#expDesc').val(desc);

            $('#formTitle').html('<i class="fas fa-edit text-warning me-2"></i> Edit Pengeluaran');
            $('#btnSubmitForm').text('Simpan Perubahan');
            $('#btnCancelEdit').show();
        });
    });
</script>

<?= $this->endSection() ?>
