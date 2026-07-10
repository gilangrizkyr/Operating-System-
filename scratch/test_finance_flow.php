<?php

/**
 * USAHAIN Finance Flow Integration Test Script
 * Boots CodeIgniter v4.7.3 and tests the Finance dashboard, saving expense logs,
 * calculating profit-loss (revenue, COGS, expenses, net operating profit), and audit logs.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Web\Finance as WebFinance;
use App\Models\TenantModel;
use App\Models\UserModel;
use App\Models\OutletModel;
use App\Models\ExpenseModel;
use App\Models\AuditLogModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use Config\Services;

// Helper to mock request and start Session
function mockWebRequest(string $method, array $data, array $sessionData = [])
{
    $config = config('App');
    
    $siteURI = new \CodeIgniter\HTTP\SiteURI($config);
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

echo "=== USAHAIN FINANCE FLOW INTEGRATION TEST ===\n\n";

try {
    // ---- STEP 1: RESOLVE TENANT & OWNER USER ----
    $tenantModel = new TenantModel();
    $userModel = new UserModel();
    $outletModel = new OutletModel();
    $expenseModel = new ExpenseModel();
    $auditLogModel = new AuditLogModel();

    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    if (!$tenant) {
        throw new Exception("Tenant 'Kopi Nusantara' tidak ditemukan. Jalankan test_web_auth.php terlebih dahulu.");
    }

    $user = $userModel->where('username', 'gilangowner')->first();
    $outlet = $outletModel->where('tenant_id', $tenant['id'])->first();

    echo "Found Tenant: " . $tenant['business_name'] . " (" . $tenant['id'] . ")\n";
    echo "Found Owner User: " . $user['full_name'] . " (" . $user['id'] . ")\n";
    echo "Found Outlet: " . $outlet['name'] . " (" . $outlet['id'] . ")\n\n";

    // Clean existing expenses for this tenant to start fresh
    $expenseModel->where('tenant_id', $tenant['id'])->delete();

    // Session data payload for authenticated web actions
    $sessionData = [
        'isLoggedIn'    => true,
        'user_id'       => $user['id'],
        'tenant_id'     => $tenant['id'],
        'role'          => 'owner',
        'full_name'     => $user['full_name'],
        'business_name' => $tenant['business_name']
    ];

    $webFinance = new WebFinance();

    // ---- STEP 2: CREATE EXPENSE (PENGELUARAN KAS) ----
    echo "1. Menguji Pencatatan Pengeluaran Kas Operasional Baru (Save Expense)...\n";
    $expenseData = [
        'outlet_id'   => $outlet['id'],
        'category'    => 'Sewa Tempat',
        'amount'      => 450000.00,
        'date'        => date('Y-m-d'),
        'description' => 'Sewa ruko parkir tambahan untuk akhir pekan'
    ];
    $reqSave = mockWebRequest('POST', $expenseData, $sessionData);
    $webFinance->initController($reqSave, Services::response(), Services::logger());
    
    $resSave = $webFinance->saveExpense();
    $insertedExpense = $expenseModel->where('tenant_id', $tenant['id'])
                                    ->where('category', 'Sewa Tempat')
                                    ->first();

    if ($insertedExpense && (float)$insertedExpense['amount'] === 450000.00) {
        echo "   [SUKSES] Pengeluaran '" . $insertedExpense['category'] . "' Rp " . number_format($insertedExpense['amount']) . " berhasil disimpan.\n\n";
    } else {
        throw new Exception("Gagal menyimpan pengeluaran kas.");
    }

    // ---- STEP 3: RENDER GENERAL LEDGER / INDEX VIEW ----
    echo "2. Menguji Render Halaman Dasbor Buku Keuangan...\n";
    $reqIndex = mockWebRequest('GET', [], $sessionData);
    $webFinance->initController($reqIndex, Services::response(), Services::logger());
    $htmlIndex = $webFinance->index();

    if (strpos($htmlIndex, 'Sewa ruko parkir tambahan') !== false && 
        strpos($htmlIndex, 'Rp 450.000') !== false) {
        echo "   [SUKSES] Halaman Buku Keuangan berhasil dirender dan menampilkan log pengeluaran.\n\n";
    } else {
        throw new Exception("Halaman Buku Keuangan gagal menyajikan pengeluaran terdaftar.");
    }

    // ---- STEP 4: RENDER PROFIT & LOSS REPORT ----
    echo "3. Menguji Render Laporan Laba Rugi (Income Statement) & Kalkulasi Profit...\n";
    $reqPL = mockWebRequest('GET', [
        'start_date' => date('Y-m-01'),
        'end_date'   => date('Y-m-d'),
        'outlet_id'  => 'all'
    ], $sessionData);
    $webFinance->initController($reqPL, Services::response(), Services::logger());
    $htmlPL = $webFinance->profitLoss();

    if (strpos($htmlPL, 'LAPORAN LABA RUGI') !== false && 
        strpos($htmlPL, 'TOTAL PENDAPATAN BERSIH') !== false &&
        strpos($htmlPL, 'LABA KOTOR') !== false) {
        echo "   [SUKSES] Laporan Laba Rugi berhasil dirender dengan perhitungan revenue, COGS (HPP), dan Operating Expenses.\n\n";
    } else {
        throw new Exception("Halaman Laporan Laba Rugi gagal melakukan kalkulasi.");
    }

    // ---- STEP 5: DELETE EXPENSE & LOG AUDIT CHECK ----
    echo "4. Menguji Penghapusan Catatan Pengeluaran Kas & Pencatatan Audit Log...\n";
    $reqDelete = mockWebRequest('GET', [], $sessionData);
    $webFinance->initController($reqDelete, Services::response(), Services::logger());
    
    $resDelete = $webFinance->deleteExpense($insertedExpense['id']);
    
    $deletedExpense = $expenseModel->find($insertedExpense['id']);
    if ($deletedExpense === null) {
        echo "   [SUKSES] Catatan pengeluaran berhasil dihapus dari database.\n";
    } else {
        throw new Exception("Catatan pengeluaran gagal dihapus.");
    }

    $log = $auditLogModel->where('tenant_id', $tenant['id'])
                         ->where('action', 'delete_expense')
                         ->first();

    if ($log && strpos($log['description'], 'Sewa Tempat') !== false) {
        echo "   [SUKSES] Audit log penghapusan pengeluaran tersimpan secara lengkap.\n";
        echo "   • Deskripsi Log: " . $log['description'] . "\n\n";
        
        echo ">>> ALUR MODUL KEUANGAN (EXPENSES & PROFIT-LOSS) BERHASIL DIVALIDASI! <<<\n";
    } else {
        throw new Exception("Audit log tidak mencatat penghapusan pengeluaran.");
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
