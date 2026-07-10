<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-dark fw-bold"><?= esc($title) ?></h1>
            <p class="text-secondary mb-0">Kelola kredensial akun karyawan, hak akses operasional, serta batasi akses fitur sistem sesuai dengan peran/role masing-masing.</p>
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

    <!-- Main Grid Area -->
    <div class="row g-4">
        <!-- Employees Table (Left Panel) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4"><i class="fas fa-users-cog text-secondary me-2"></i> Karyawan Terdaftar</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Email / Telepon</th>
                                    <th>Role Akses</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= esc($u['full_name']) ?></div>
                                            <?php if ($u['id'] === session()->get('user_id')): ?>
                                                <span class="badge bg-primary-subtle text-primary small">Akun Anda</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-monospace text-secondary"><?= esc($u['username']) ?></td>
                                        <td>
                                            <div class="small"><?= esc($u['email']) ?></div>
                                            <div class="small text-muted font-monospace"><?= esc($u['phone'] ?: '-') ?></div>
                                        </td>
                                        <td>
                                            <?php
                                                $badgeClass = 'bg-secondary';
                                                if ($u['role'] === 'owner') $badgeClass = 'bg-dark';
                                                elseif ($u['role'] === 'manager') $badgeClass = 'bg-primary';
                                                elseif ($u['role'] === 'kasir') $badgeClass = 'bg-success';
                                                elseif ($u['role'] === 'finance') $badgeClass = 'bg-info';
                                                elseif ($u['role'] === 'gudang') $badgeClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= esc($roles[$u['role']] ?? $u['role']) ?></span>
                                        </td>
                                        <td>
                                            <?php if ($u['is_active'] == 1): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success"><i class="fas fa-circle me-1 small"></i> Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger bg-opacity-10 text-danger"><i class="fas fa-circle me-1 small"></i> Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-outline-secondary btn-sm me-1 btn-edit-user"
                                                    data-id="<?= esc($u['id']) ?>"
                                                    data-username="<?= esc($u['username']) ?>"
                                                    data-email="<?= esc($u['email']) ?>"
                                                    data-name="<?= esc($u['full_name']) ?>"
                                                    data-phone="<?= esc($u['phone']) ?>"
                                                    data-role="<?= esc($u['role']) ?>"
                                                    data-active="<?= esc($u['is_active']) ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if ($u['id'] !== session()->get('user_id')): ?>
                                                <a href="/users/delete/<?= esc($u['id']) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus akun karyawan ini?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Employee Form (Right Panel) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4" id="formTitle"><i class="fas fa-user-plus text-primary me-2"></i> Tambah Karyawan</h5>
                    
                    <form action="/users/save" method="POST" id="userForm">
                        <input type="hidden" name="id" id="userId">

                        <div class="mb-3">
                            <label for="userFullName" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" name="full_name" id="userFullName" required placeholder="Contoh: Andi Wijaya">
                        </div>

                        <div class="mb-3">
                            <label for="userUsername" class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control font-monospace" name="username" id="userUsername" required placeholder="Contoh: andikasir">
                        </div>

                        <div class="mb-3">
                            <label for="userEmail" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="email" id="userEmail" required placeholder="Contoh: andi@gmail.com">
                        </div>

                        <div class="mb-3">
                            <label for="userPhone" class="form-label fw-semibold">No. Telepon / WA</label>
                            <input type="text" class="form-control font-monospace" name="phone" id="userPhone" placeholder="Contoh: 0812345678">
                        </div>

                        <div class="mb-3">
                            <label for="userRole" class="form-label fw-semibold">Role Akses</label>
                            <select class="form-select" name="role" id="userRole" required>
                                <?php foreach ($roles as $val => $label): ?>
                                    <option value="<?= esc($val) ?>"><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="userPassword" class="form-label fw-semibold">Password</label>
                            <input type="password" class="form-control" name="password" id="userPassword" placeholder="Password (Min. 6 Karakter)">
                            <small class="text-secondary d-block mt-1" id="passHelpText">Wajib diisi untuk karyawan baru.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block">Status Akun</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="userActive" value="1" checked>
                                <label class="form-check-label" for="userActive">Aktif / Diizinkan Login</label>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-secondary w-50" id="btnCancelEdit" style="display: none;" onclick="resetUserForm()">Batal</button>
                            <button type="submit" class="btn btn-primary w-100" id="btnSubmitForm">Simpan Karyawan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function resetUserForm() {
        $('#userId').val('');
        $('#userFullName').val('');
        $('#userUsername').val('');
        $('#userEmail').val('');
        $('#userPhone').val('');
        $('#userRole').val('kasir');
        $('#userPassword').val('');
        $('#userActive').prop('checked', true);
        
        $('#passHelpText').text('Wajib diisi untuk karyawan baru.');
        $('#userPassword').prop('required', true);
        
        $('#formTitle').html('<i class="fas fa-user-plus text-primary me-2"></i> Tambah Karyawan');
        $('#btnSubmitForm').text('Simpan Karyawan');
        $('#btnCancelEdit').hide();
    }

    $(document).ready(function() {
        // Enforce password required on add
        $('#userPassword').prop('required', true);

        // Edit Employee
        $('.btn-edit-user').on('click', function() {
            const id = $(this).data('id');
            const username = $(this).data('username');
            const email = $(this).data('email');
            const name = $(this).data('name');
            const phone = $(this).data('phone');
            const role = $(this).data('role');
            const active = $(this).data('active');

            $('#userId').val(id);
            $('#userFullName').val(name);
            $('#userUsername').val(username);
            $('#userEmail').val(email);
            $('#userPhone').val(phone);
            $('#userRole').val(role);
            $('#userPassword').val('');
            $('#userActive').prop('checked', active == 1);

            $('#passHelpText').text('Kosongkan password jika tidak ingin mengganti.');
            $('#userPassword').prop('required', false);

            $('#formTitle').html('<i class="fas fa-edit text-warning me-2"></i> Edit Karyawan');
            $('#btnSubmitForm').text('Simpan Perubahan');
            $('#btnCancelEdit').show();
        });
    });
</script>

<?= $this->endSection() ?>
