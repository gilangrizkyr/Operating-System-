<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0">Jejak forensik sistem yang merekam seluruh aktivitas penting, mutasi stok, penyesuaian kasir, dan perubahan data.</p>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="alert alert-dark border-0 shadow-sm mb-4 d-flex align-items-center p-3" style="border-radius: 12px; background-color: #0F172A; color: #E2E8F0;">
        <i class="fas fa-shield-alt fa-2x me-3 text-info"></i>
        <div>
            <h6 class="fw-bold mb-1 text-white">Catatan Aktivitas Terenkripsi & Read-Only</h6>
            <small class="text-white-50">Log audit ini disimpan secara otomatis dan permanen demi mencegah manipulasi internal oleh karyawan atau penyusup luar.</small>
        </div>
    </div>

    <!-- Logs Table Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fas fa-history text-secondary me-2"></i> Log Aktivitas Sistem (Terbaru)</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu Aktivitas</th>
                            <th>Pengguna</th>
                            <th>Modul</th>
                            <th>Aksi</th>
                            <th>Deskripsi / Detail Aktivitas</th>
                            <th>Alamat IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">Belum ada jejak aktivitas tercatat.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td class="font-monospace text-secondary" style="font-size: 0.85rem;"><?= esc($log['created_at']) ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($log['user_name'] ?: 'Sistem/Otomatis') ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-dark border px-2 py-1 small"><?= strtoupper(esc($log['module'])) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark bg-opacity-10 text-dark px-2 py-1 small fw-semibold"><?= esc($log['action']) ?></span>
                                    </td>
                                    <td>
                                        <div class="text-dark small fw-semibold" style="max-width: 450px;"><?= esc($log['description']) ?></div>
                                    </td>
                                    <td>
                                        <span class="font-monospace text-muted small" title="<?= esc($log['user_agent']) ?>"><?= esc($log['ip_address']) ?></span>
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

<?= $this->endSection() ?>
