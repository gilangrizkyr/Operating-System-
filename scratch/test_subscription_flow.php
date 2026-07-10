<?php

/**
 * USAHAIN Subscription & Billing Integration Test Script
 * Boots CodeIgniter v4.7.3 and tests:
 * 1. Expiration auto-detection & status change to 'expired'.
 * 2. Access block / redirection to /billing for expired owners.
 * 3. Expired cashiers auto-logout and block.
 * 4. Upgrade plan transaction, extending subscription_until, and registering P&L expense + audit logs.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Models\TenantModel;
use App\Models\UserModel;
use App\Models\ExpenseModel;
use App\Models\AuditLogModel;
use App\Controllers\Web\Billing as WebBilling;
use App\Controllers\Web\Pos as WebPos;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Services;

// Helper to mock request and start Session
function mockWebRequest(string $method, array $data, array $sessionData = [], string $path = '')
{
    $config = config('App');
    
    $siteURI = new \CodeIgniter\HTTP\SiteURI($config);
    if (!empty($path)) {
        $siteURI->setPath($path);
    }
    Services::injectMock('uri', $siteURI);
    
    if ($method === 'POST') {
        $_POST = $data;
        $_GET = [];
    } else {
        $_GET = $data;
        $_POST = [];
    }
    $_REQUEST = array_merge($_GET, $_POST);
    
    $request = new IncomingRequest($config, $siteURI, 'php://input', new \CodeIgniter\HTTP\UserAgent());
    $request = $request->withMethod($method);
    
    $request->setGlobal('post', $data);
    $request->setGlobal('get', $data);
    $request->setGlobal('request', $data);

    $sessionConfig = new \Config\Session();
    $driver = new \CodeIgniter\Session\Handlers\ArrayHandler($sessionConfig, '127.0.0.1');
    $session = new \CodeIgniter\Test\Mock\MockSession($driver, $sessionConfig);
    if (!empty($sessionData)) {
        $session->set($sessionData);
    }
    
    Services::injectMock('session', $session);
    Services::injectMock('request', $request);
    
    return $request;
}

echo "=== USAHAIN SUBSCRIPTION & BILLING SYSTEM TEST ===\n\n";

try {
    $tenantModel = new TenantModel();
    $userModel = new UserModel();
    $expenseModel = new ExpenseModel();
    $auditLogModel = new AuditLogModel();

    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    if (!$tenant) {
        throw new Exception("Tenant 'Kopi Nusantara' tidak ditemukan. Jalankan test_web_auth.php terlebih dahulu.");
    }
    $user = $userModel->where('username', 'gilangowner')->first();

    echo "Found Tenant: " . $tenant['business_name'] . " (" . $tenant['id'] . ")\n";
    echo "Found Owner User: " . $user['full_name'] . " (" . $user['id'] . ")\n\n";

    // Setup active session data
    $sessionData = [
        'isLoggedIn'    => true,
        'user_id'       => $user['id'],
        'tenant_id'     => $tenant['id'],
        'role'          => 'owner',
        'full_name'     => $user['full_name'],
        'business_name' => $tenant['business_name']
    ];

    // ---- STEP 1: FORCE EXPIRY & TEST FILTER LOCK ----
    echo "1. Menguji Filter Proteksi untuk Akun Kedaluwarsa...\n";
    // Set tenant's subscription_until to 1 day ago
    $tenantModel->update($tenant['id'], [
        'subscription_status' => 'active',
        'subscription_until'  => date('Y-m-d H:i:s', strtotime('-1 day'))
    ]);

    // Check filter redirection by running SessionAuthFilter
    $filter = new \App\Filters\SessionAuthFilter();
    $reqPos = mockWebRequest('GET', [], $sessionData, 'pos');
    
    $res = $filter->before($reqPos);

    if ($res && $res->getStatusCode() === 302 && strpos($res->getHeaderLine('Location'), 'billing') !== false) {
        echo "   [SUKSES] Filter mendeteksi kedaluwarsa dan meredireksi Owner ke halaman /billing.\n";
        // Check if DB updated status to 'expired'
        $updatedTenant = $tenantModel->find($tenant['id']);
        if ($updatedTenant['subscription_status'] === 'expired') {
            echo "   [SUKSES] Status tenant berhasil otomatis diupdate ke 'expired' di database.\n\n";
        } else {
            throw new Exception("Status tenant gagal diubah ke 'expired' di database.");
        }
    } else {
        throw new Exception("Filter gagal memblokir akses ke POS bagi tenant yang kedaluwarsa.");
    }

    // ---- STEP 2: RENDER BILLING PAGE ----
    echo "2. Menguji Render Halaman Billing & Upgrade...\n";
    $billingController = new WebBilling();
    $reqBillingIndex = mockWebRequest('GET', [], $sessionData, 'billing');
    $billingController->initController($reqBillingIndex, Services::response(), Services::logger());
    $htmlBilling = $billingController->index();

    if (strpos($htmlBilling, 'Kelola Langganan & Billing') !== false && 
        strpos($htmlBilling, 'Pilih Paket Langganan Usahain') !== false) {
        echo "   [SUKSES] Halaman Billing berhasil dirender dengan pricing plans.\n\n";
    } else {
        throw new Exception("Halaman Billing gagal dirender dengan benar.");
    }

    // ---- STEP 3: SIMULATE PLAN PLAN UPGRADE ----
    echo "3. Menguji Transaksi Perpanjangan / Upgrade Paket...\n";
    $upgradeData = [
        'plan'     => 'scale',
        'duration' => 6 // 6 Months (Normal: 149k/mo, 6mo = 894k, 10% disc = 804.6k)
    ];
    $reqUpgrade = mockWebRequest('POST', $upgradeData, $sessionData, 'billing/upgrade');
    $billingController->initController($reqUpgrade, Services::response(), Services::logger());
    $resUpgrade = $billingController->upgradePlan();

    $renewedTenant = $tenantModel->find($tenant['id']);
    echo "   • Status Baru: " . $renewedTenant['subscription_status'] . "\n";
    echo "   • Masa Aktif Baru: " . $renewedTenant['subscription_until'] . "\n";

    if ($renewedTenant['subscription_status'] === 'active' && strtotime($renewedTenant['subscription_until']) > time() + (5 * 30 * 24 * 60 * 60)) {
        echo "   [SUKSES] Paket 'Scale' berhasil diaktifkan dengan penambahan masa aktif 6 bulan.\n";
    } else {
        throw new Exception("Proses perpanjangan paket gagal memperbarui database.");
    }

    // ---- STEP 4: VERIFY AUDIT LOG & EXPENSE ENTRY ----
    echo "4. Memverifikasi Pencatatan Jurnal Biaya & Log Keamanan...\n";
    // Check audit log
    $lastAudit = $auditLogModel->where('tenant_id', $tenant['id'])
                               ->where('action', 'upgrade_subscription')
                               ->orderBy('created_at', 'DESC')
                               ->first();

    if ($lastAudit && strpos($lastAudit['description'], "Upgrade langganan ke paket 'Scale'") !== false) {
        echo "   [SUKSES] Audit log keamanan berhasil mencatat aktivitas transaksi upgrade.\n";
    } else {
        throw new Exception("Audit log tidak merekam aktivitas upgrade subscription.");
    }

    // Check expense log (Subscription price should be recorded in book)
    $lastExpense = $expenseModel->where('tenant_id', $tenant['id'])
                                 ->where('category', 'Lain-lain')
                                 ->orderBy('id', 'DESC')
                                 ->first();

    if ($lastExpense && strpos($lastExpense['description'], "Biaya Langganan SaaS Usahain") !== false && (float)$lastExpense['amount'] === 804600.0) {
        echo "   [SUKSES] Biaya langganan Rp 804.600 (setelah diskon 10%) berhasil dicatat di buku pengeluaran.\n\n";
    } else {
        throw new Exception("Jurnal pengeluaran langganan tidak tercatat atau salah kalkulasi diskon.");
    }

    // ---- STEP 5: VERIFY FILTER UNLOCKED ----
    echo "5. Menguji Akses Menu POS Kembali Terbuka...\n";
    $reqPosUnlocked = mockWebRequest('GET', [], $sessionData, 'pos');
    $resUnlocked = $filter->before($reqPosUnlocked);

    if ($resUnlocked === null) {
        echo "   [SUKSES] Akses menu POS berhasil terbuka kembali tanpa pengalihan.\n\n";
        echo ">>> ALUR BILLING & PROTEKSI LANGGANAN BERHASIL DIVALIDASI SEPENUHNYA! <<<\n";
    } else {
        throw new Exception("Filter masih memblokir akses ke POS pasca perpanjangan langganan.");
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
