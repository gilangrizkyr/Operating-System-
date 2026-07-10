<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- AI Promo Composer Panel -->
    <div class="col-12 col-lg-7">
        <div class="card card-outline card-info border-0 shadow-lg" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h4 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fas fa-magic text-info me-2"></i> AI Campaign Composer
                </h4>
            </div>
            <div class="card-body p-4">
                <!-- AI Generator Setup -->
                <div class="row g-3 align-items-end mb-4">
                    <div class="col-12 col-sm-8">
                        <label for="campaignSegment" class="form-label fw-bold text-secondary">Target Segment Pelanggan</label>
                        <select class="form-select" id="campaignSegment">
                            <option value="all">Semua Pelanggan Terdaftar</option>
                            <option value="loyal">Pelanggan Loyal (> 100 Poin)</option>
                            <option value="inactive">Pelanggan Inaktif (> 30 Hari Tanpa Transaksi)</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4">
                        <button type="button" class="btn btn-info text-white w-100 py-2 fw-bold" id="btnGenerateAi">
                            <i class="fas fa-robot me-1"></i> Generate AI Copy
                        </button>
                    </div>
                </div>

                <!-- Form to Send Campaign -->
                <form action="/crm/campaign/send" method="POST" id="campaignForm">
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label for="messageTextarea" class="form-label fw-bold text-secondary d-flex justify-content-between">
                            <span>Teks Broadcast WhatsApp</span>
                            <span class="text-info small cursor-pointer" onclick="copyTemplate()"><i class="far fa-copy me-1"></i>Salin Template</span>
                        </label>
                        <textarea class="form-control font-monospace p-3" id="messageTextarea" name="message" rows="10" placeholder="Klik tombol 'Generate AI Copy' di atas atau tulis pesan kampanye Anda sendiri di sini..." style="border-radius: 8px; font-size: 0.9rem; line-height: 1.5;"></textarea>
                    </div>

                    <!-- Hidden input to store selected customers -->
                    <div id="selectedCustomersContainer"></div>

                    <button type="button" class="btn btn-success w-100 py-3 fw-bold rounded-lg shadow-sm" id="btnSubmitBroadcast" style="border-radius: 10px; font-size: 1.1rem;">
                        <i class="fab fa-whatsapp me-1"></i> Kirim Broadcast Simulasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Audience Selection Panel -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-lg h-100" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h4 class="card-title font-weight-bold text-dark mb-0">
                    <i class="fas fa-users text-primary me-2"></i> Pilih Penerima (Audience)
                </h4>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small"><strong id="selectedCount">0</strong> dari <strong><?= count($customers) ?></strong> dipilih</span>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAllCheckbox" checked>
                        <label class="form-check-label small fw-bold text-secondary" for="selectAllCheckbox">Pilih Semua</label>
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th style="width: 40px;"></th>
                                <th>Nama Pelanggan</th>
                                <th>No. WhatsApp</th>
                                <th class="text-end">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($customers)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada pelanggan terdaftar.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($customers as $c): ?>
                                    <tr class="audience-row" data-points="<?= $c['points'] ?>">
                                        <td>
                                            <input class="form-check-input audience-checkbox" type="checkbox" value="<?= $c['id'] ?>" checked id="chk-<?= $c['id'] ?>">
                                        </td>
                                        <td>
                                            <label class="form-check-label fw-bold text-dark d-block mb-0 cursor-pointer" for="chk-<?= $c['id'] ?>">
                                                <?= esc($c['name']) ?>
                                            </label>
                                        </td>
                                        <td class="text-muted small"><?= esc($c['phone']) ?></td>
                                        <td class="text-end fw-semibold text-info"><?= esc($c['points']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script to handle AI generation and checkbox bindings -->
<script>
    $(document).ready(function() {
        // Update checkbox counter initially
        updateSelectedCounter();

        // Checkbox listeners
        $('.audience-checkbox').on('change', function() {
            updateSelectedCounter();
        });

        // Select All listener
        $('#selectAllCheckbox').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.audience-checkbox:visible').prop('checked', isChecked);
            updateSelectedCounter();
        });

        // Segment selection auto-filter audience
        $('#campaignSegment').on('change', function() {
            const val = $(this).val();
            
            if (val === 'all') {
                $('.audience-row').show();
            } else if (val === 'loyal') {
                $('.audience-row').each(function() {
                    const points = parseInt($(this).data('points'));
                    if (points > 100) {
                        $(this).show();
                    } else {
                        $(this).hide();
                        $(this).find('.audience-checkbox').prop('checked', false);
                    }
                });
            } else if (val === 'inactive') {
                // Mock filtering for demo: show even/odd ID matching
                $('.audience-row').each(function(index) {
                    if (index % 2 === 0) {
                        $(this).show();
                    } else {
                        $(this).hide();
                        $(this).find('.audience-checkbox').prop('checked', false);
                    }
                });
            }
            updateSelectedCounter();
        });

        // Submit button validation & injection
        $('#btnSubmitBroadcast').on('click', function() {
            const message = $('#messageTextarea').val().trim();
            if (message === '') {
                alert('Teks pesan broadcast tidak boleh kosong!');
                return;
            }

            const checkedCount = $('.audience-checkbox:checked').length;
            if (checkedCount === 0) {
                alert('Silakan pilih minimal satu pelanggan penerima di panel kanan!');
                return;
            }

            // Populate hidden inputs in the form
            const $container = $('#selectedCustomersContainer');
            $container.empty();
            
            $('.audience-checkbox:checked').each(function() {
                $container.append(`<input type="hidden" name="customers[]" value="${$(this).val()}">`);
            });

            $('#campaignForm').submit();
        });

        // AI Copywriting Generator Trigger
        $('#btnGenerateAi').on('click', function() {
            const segment = $('#campaignSegment').val();
            const btn = $(this);
            
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Generating...');
            
            $.ajax({
                url: '/crm/campaign/generate',
                method: 'POST',
                data: {
                    segment: segment,
                    <?= csrf_token() ?>: '<?= csrf_hash() ?>'
                },
                success: function(res) {
                    if (res.success) {
                        $('#messageTextarea').val(res.message);
                    } else {
                        alert('Gagal membuat draf AI: ' + res.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan jaringan saat menghubungi AI Co-Pilot.');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fas fa-robot me-1"></i> Generate AI Copy');
                }
            });
        });
    });

    function updateSelectedCounter() {
        const checkedCount = $('.audience-checkbox:checked').length;
        $('#selectedCount').text(checkedCount);
    }
</script>
<?= $this->endSection() ?>
