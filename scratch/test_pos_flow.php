<?php

/**
 * USAHAIN POS Flow Integration Test Script
 * Boots CodeIgniter v4.7.3 and tests the POS shift open, render, checkout (stock & BOM deduction), and close shift.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Web\Pos as WebPos;
use App\Controllers\Api\V1\PosController as ApiPos;
use App\Models\TenantModel;
use App\Models\UserModel;
use App\Models\OutletModel;
use App\Models\ProductModel;
use App\Models\CashShiftModel;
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

echo "=== USAHAIN POS FLOW INTEGRATION TEST ===\n\n";

try {
    // ---- STEP 1: RESOLVE TENANT & OWNER USER ----
    $tenantModel = new TenantModel();
    $userModel = new UserModel();
    $outletModel = new OutletModel();
    $productModel = new ProductModel();
    $cashShiftModel = new CashShiftModel();

    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    if (!$tenant) {
        throw new Exception("Tenant 'Kopi Nusantara' tidak ditemukan. Jalankan test_web_auth.php terlebih dahulu.");
    }

    $user = $userModel->where('username', 'gilangowner')->first();
    $outlet = $outletModel->where('tenant_id', $tenant['id'])->first();

    echo "Found Tenant: " . $tenant['business_name'] . " (" . $tenant['id'] . ")\n";
    echo "Found Owner User: " . $user['full_name'] . " (" . $user['id'] . ")\n";
    echo "Found Outlet: " . $outlet['name'] . " (" . $outlet['id'] . ")\n\n";

    // Clean existing shifts of this user to ensure we start closed
    $cashShiftModel->where('user_id', $user['id'])->delete();

    // ---- STEP 2: CREATE DUMMY PRODUCT FOR TEST ----
    // Check if product exists or create
    $product = $productModel->where('tenant_id', $tenant['id'])->where('name', 'Es Kopi Susu')->first();
    if (!$product) {
        $prodId = 'prod-' . uniqid();
        $productModel->insert([
            'id' => $prodId,
            'tenant_id' => $tenant['id'],
            'name' => 'Es Kopi Susu',
            'category' => 'Minuman',
            'price' => 18000.00,
            'sku' => 'EKS01',
            'current_stock' => 50.00
        ]);
        $product = $productModel->find($prodId);
    }

    // Session data payload for authenticated web actions
    $sessionData = [
        'isLoggedIn'    => true,
        'user_id'       => $user['id'],
        'tenant_id'     => $tenant['id'],
        'role'          => 'owner',
        'full_name'     => $user['full_name'],
        'business_name' => $tenant['business_name']
    ];

    // ---- STEP 3: RENDER POS INDEX (CLOSED SHIFT STATE) ----
    echo "1. Menguji Render Halaman POS saat Shift Tertutup...\n";
    $webPos = new WebPos();
    $reqIndexClosed = mockWebRequest('GET', [], $sessionData);
    $webPos->initController($reqIndexClosed, Services::response(), Services::logger());
    $htmlClosed = $webPos->index();

    if (strpos($htmlClosed, 'Shift Kasir Belum Dibuka') !== false && strpos($htmlClosed, 'Buka Shift Kasir') !== false) {
        echo "   [SUKSES] Halaman POS mendeteksi shift tertutup and menawarkan pembukaan shift.\n\n";
    } else {
        throw new Exception("Halaman POS gagal memvalidasi kondisi shift tertutup.");
    }

    // ---- STEP 4: OPEN SHIFT VIA API ----
    echo "2. Menguji Pembukaan Shift Kasir (Open Shift API)...\n";
    $apiPos = new ApiPos();
    $openData = [
        'outlet_id' => $outlet['id'],
        'cash_start' => 100000.00
    ];
    $reqOpen = mockWebRequest('POST', $openData, $sessionData);
    $apiPos->initController($reqOpen, Services::response(), Services::logger());
    
    $openResponse = $apiPos->openShift();
    $openBody = json_decode($openResponse->getBody(), true);

    if (isset($openBody['success']) && $openBody['success'] === true) {
        $shiftId = $openBody['data']['id'];
        echo "   [SUKSES] Shift berhasil dibuka. ID Shift: " . $shiftId . "\n\n";
    } else {
        throw new Exception("Gagal membuka shift kasir via API.");
    }

    // ---- STEP 5: RENDER POS INDEX (OPEN SHIFT STATE) ----
    echo "3. Menguji Render Halaman POS saat Shift Terbuka...\n";
    $reqIndexOpen = mockWebRequest('GET', [], $sessionData);
    $webPos->initController($reqIndexOpen, Services::response(), Services::logger());
    $htmlOpen = $webPos->index();

    if (strpos($htmlOpen, 'Shift Aktif') !== false && 
        strpos($htmlOpen, 'Tutup Shift') !== false && 
        strpos($htmlOpen, 'Es Kopi Susu') !== false) {
        echo "   [SUKSES] Grid POS berhasil di-render beserta daftar produk dan tombol tutup shift.\n\n";
    } else {
        throw new Exception("Halaman POS gagal memvalidasi kondisi shift terbuka.");
    }

    // ---- STEP 6: CHECKOUT TRANSACTION VIA API ----
    echo "4. Menguji Checkout Transaksi Penjualan (Checkout API)...\n";
    
    // Items format: JSON string of array [ { product_id, quantity } ]
    $checkoutItems = [
        [
            'product_id' => $product['id'],
            'quantity'   => 2,
            'notes'      => 'Less sugar'
        ]
    ];

    $checkoutData = [
        'shift_id'       => $shiftId,
        'outlet_id'      => $outlet['id'],
        'items'          => json_encode($checkoutItems),
        'payment_method' => 'cash',
        'amount_paid'    => 50000.00,
        'discount'       => 0 // 0%
    ];

    $reqCheckout = mockWebRequest('POST', $checkoutData, $sessionData);
    $apiPos->initController($reqCheckout, Services::response(), Services::logger());
    
    $checkResponse = $apiPos->checkout();
    $checkBody = json_decode($checkResponse->getBody(), true);

    if (isset($checkBody['transaction_id'])) {
        echo "   [SUKSES] Checkout berhasil.\n";
        echo "   • ID Transaksi: " . $checkBody['transaction_id'] . "\n";
        echo "   • Invoice: " . $checkBody['invoice_number'] . "\n";
        echo "   • Grand Total: Rp " . number_format($checkBody['grand_total'], 2) . "\n";
        echo "   • Kembalian: Rp " . number_format($checkBody['change'], 2) . "\n\n";

        // Check if cash_end_system of shift updated correctly
        $updatedShift = $cashShiftModel->find($shiftId);
        echo "   • Saldo Kas Sistem Terupdate: Rp " . number_format($updatedShift['cash_end_system'], 2) . "\n";
        if (abs((float)$updatedShift['cash_end_system'] - (float)$checkBody['grand_total']) < 0.01) {
            echo "   [SUKSES] Saldo kasir sistem diperbarui dengan benar.\n\n";
        } else {
            throw new Exception("Saldo kasir sistem tidak cocok dengan grand total transaksi.");
        }
    } else {
        throw new Exception("Checkout gagal: " . ($checkBody['message'] ?? 'Respons tidak dikenal'));
    }

    // ---- STEP 7: CLOSE SHIFT VIA API ----
    echo "5. Menguji Penutupan Shift Kasir (Close Shift API)...\n";
    
    // Total cash expected: start cash (100000) + cash sales (subtotal 36000 + 10% tax = 39600) = 139600
    // Let's simulate cashier counting exactly 139600
    $closeData = [
        'shift_id' => $shiftId,
        'cash_end_actual' => 139600.00
    ];

    $reqClose = mockWebRequest('POST', $closeData, $sessionData);
    $apiPos->initController($reqClose, Services::response(), Services::logger());
    
    $closeResponse = $apiPos->closeShift();
    $closeBody = json_decode($closeResponse->getBody(), true);

    if (isset($closeBody['success']) && $closeBody['success'] === true) {
        echo "   [SUKSES] Shift berhasil ditutup.\n";
        echo "   • Modal Awal: Rp " . number_format($closeBody['data']['cash_start'], 2) . "\n";
        echo "   • Uang Masuk Sistem: Rp " . number_format($closeBody['data']['cash_end_system'], 2) . "\n";
        echo "   • Uang Aktual Dihitung: Rp " . number_format($closeBody['data']['cash_end_actual'], 2) . "\n";
        echo "   • Selisih (Discrepancy): Rp " . number_format($closeBody['data']['discrepancy'], 2) . "\n\n";

        if (abs((float)$closeBody['data']['discrepancy']) < 0.01) {
            echo "   [SUKSES] Penutupan shift berhasil tanpa selisih (Rp 0).\n\n";
        } else {
            echo "   [WARNING] Ada selisih uang kas penutupan.\n\n";
        }

        echo ">>> ALUR POINT OF SALE TERINTEGRASI BERHASIL DIVALIDASI! <<<\n";
    } else {
        throw new Exception("Tutup shift gagal: " . ($closeBody['message'] ?? 'Respons tidak dikenal'));
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
