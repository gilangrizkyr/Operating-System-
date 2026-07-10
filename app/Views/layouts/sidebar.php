<?php
$role = session()->get('role');
$fullName = session()->get('full_name');
$businessName = session()->get('business_name');
?>
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ms-auto">
        <!-- Mock Notifications Dropdown -->
        <li class="nav-item dropdown me-2">
            <a class="nav-link position-relative" data-bs-toggle="dropdown" href="#" aria-expanded="false" id="notifBell">
                <i class="far fa-bell"></i>
                <span class="badge bg-danger navbar-badge" id="notifBadge" style="display: none; font-size: 0.65rem; position: absolute; top: 2px; right: 2px; padding: 2px 4px; border-radius: 50%;">0</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow border-0" style="min-width: 290px; border-radius: 12px;" id="notifDropdown">
                <span class="dropdown-header fw-bold text-dark"><i class="far fa-bell me-2"></i> Notifikasi Sistem</span>
                <div class="dropdown-divider"></div>
                <div id="notifList" class="p-2" style="max-height: 250px; overflow-y: auto;">
                    <div class="text-center text-secondary py-3 small" id="noNotifMessage">Tidak ada notifikasi baru.</div>
                </div>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer text-center small text-secondary" id="clearNotifBtn">Bersihkan Semua</a>
            </div>
        </li>
        <li class="nav-item d-flex align-items-center me-3">
            <span class="badge bg-secondary text-white font-monospace"><?= strtoupper($role) ?></span>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-user"></i>
                <span class="d-none d-md-inline ms-1"><?= esc($fullName) ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-header">Profil Pengguna</span>
                <div class="dropdown-divider"></div>
                <a href="/logout" class="dropdown-item text-danger">
                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar Aplikasi
                </a>
            </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/dashboard" class="brand-link text-decoration-none">
        <span class="brand-text font-weight-bold text-info ms-3 fs-4">Usahain</span>
        <span class="brand-text font-weight-light text-white-50 fs-6 d-block ms-3"><?= esc($businessName) ?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-item">
                    <a href="/dashboard" class="nav-link <?= current_url(true)->getPath() === '/dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dasbor</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/ai-copilot" class="nav-link <?= current_url(true)->getPath() === '/ai-copilot' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-robot text-info"></i>
                        <p class="fw-bold">AI Co-Pilot</p>
                    </a>
                </li>

                <?php if (in_array($role, ['owner', 'manager', 'kasir'], true)): ?>
                <li class="nav-item">
                    <a href="/pos" class="nav-link <?= current_url(true)->getPath() === '/pos' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-cash-register"></i>
                        <p>Point of Sale (POS)</p>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (in_array($role, ['owner', 'manager', 'gudang'], true)): ?>
                <li class="nav-header">INVENTORI</li>
                <li class="nav-item">
                    <a href="/inventory" class="nav-link <?= current_url(true)->getPath() === '/inventory' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>Kelola Inventori</p>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (in_array($role, ['owner', 'finance'], true)): ?>
                <li class="nav-header">KEUANGAN</li>
                <li class="nav-item">
                    <a href="/finance" class="nav-link <?= current_url(true)->getPath() === '/finance' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-file-invoice-dollar"></i>
                        <p>Buku Keuangan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/finance/profit-loss" class="nav-link <?= current_url(true)->getPath() === '/finance/profit-loss' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Laba Rugi</p>
                    </a>
                </li>
                <?php endif; ?>

                <?php if (in_array($role, ['owner', 'marketing'], true)): ?>
                <li class="nav-header">CRM & MARKETING</li>
                <li class="nav-item">
                    <a href="/crm" class="nav-link <?= current_url(true)->getPath() === '/crm' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Data Pelanggan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/crm/campaign" class="nav-link <?= current_url(true)->getPath() === '/crm/campaign' ? 'active' : '' ?>">
                        <i class="nav-icon fab fa-whatsapp"></i>
                        <p>WA Campaign (AI)</p>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($role === 'owner'): ?>
                <li class="nav-header">SISTEM</li>
                <li class="nav-item">
                    <a href="/users" class="nav-link <?= current_url(true)->getPath() === '/users' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>Manajemen Karyawan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/billing" class="nav-link <?= current_url(true)->getPath() === '/billing' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-credit-card"></i>
                        <p>Langganan & Billing</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/audit-logs" class="nav-link <?= current_url(true)->getPath() === '/audit-logs' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Audit Log</p>
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item mt-4">
                    <a href="/logout" class="nav-link text-danger">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Keluar</p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
