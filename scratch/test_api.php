<?php

/**
 * USAHAIN Integration Test Script
 * This script boots CodeIgniter v4.7.3 and simulates API calls to verify Auth, Shift, and POS checkout logic.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development'); // Pre-define ENVIRONMENT to prevent namespace resolution errors in bootConsole

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode (loads autoloader, configurations, functions, etc.)
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Api\V1\AuthController;
use App\Controllers\Api\V1\PosController;
use App\Models\RawMaterialModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use Config\Services;

// Helper to mock request
function mockRequest(string $method, array $data, array $headers = [])
{
    $config = config('App');
    $uri = new URI($config->baseURL);
    
    // Populate superglobals BEFORE creating IncomingRequest
    if ($method === 'POST') {
        $_POST = $data;
        $_GET = [];
    } else {
        $_GET = $data;
        $_POST = [];
    }
    $_REQUEST = array_merge($_GET, $_POST);
    
    // Create custom incoming request
    $request = new IncomingRequest($config, $uri, 'php://input', new \CodeIgniter\HTTP\UserAgent());
    $request = $request->withMethod($method);
    
    // Explicitly set globals on the request object for validation and getVar()
    $request->setGlobal('post', $data);
    $request->setGlobal('get', $data);
    $request->setGlobal('request', $data);
    
    // Set headers
    foreach ($headers as $key => $val) {
        $request->setHeader($key, $val);
    }
    
    // Inject request mock so Services::request() returns this custom request
    Services::injectMock('request', $request);
    
    return $request;
}

echo "=== USAHAIN API INTEGRATION TEST ===\n\n";

try {
    // ---- TEST STEP 1: AUTH LOGIN ----
    echo "1. Menguji Login API untuk Kasir...\n";
    $authController = new AuthController();
    
    $req = mockRequest('POST', [
        'login'    => 'cashier',
        'password' => 'cashier123'
    ]);
    
    $authController->initController(
        $req,
        Services::response(),
        Services::logger()
    );

    $loginResponse = $authController->login();
    $loginResult = json_decode($loginResponse->getBody(), true);

    if (!$loginResult['success']) {
        throw new Exception("Gagal login: " . ($loginResult['message'] ?? json_encode($loginResult)) . "\nErrors: " . json_encode($loginResult['errors'] ?? []));
    }

    $jwtToken = $loginResult['data']['token'];
    $tenantId = $loginResult['data']['tenant']['id'];
    echo "   [SUKSES] Token JWT didapatkan: " . substr($jwtToken, 0, 20) . "...\n\n";

    // ---- TEST STEP 2: OPEN SHIFT ----
    echo "2. Menguji Buka Shift POS...\n";
    $posController = new PosController();
    
    // Simulate JWT Filter step (inject claims)
    $decodedClaims = \App\Libraries\JWTAuth::validateToken($jwtToken);
    $reqOpen = mockRequest('POST', [
        'outlet_id'  => 'outlet-1',
        'cash_start' => 250000
    ], [
        'Authorization' => 'Bearer ' . $jwtToken
    ]);
    $reqOpen->decodedToken = $decodedClaims;

    $posController->initController(
        $reqOpen,
        Services::response(),
        Services::logger()
    );

    $shiftResponse = $posController->openShift();
    $shiftResult = json_decode($shiftResponse->getBody(), true);

    if (!$shiftResult['success']) {
        throw new Exception("Gagal buka shift: " . ($shiftResult['message'] ?? json_encode($shiftResult)) . "\nErrors: " . json_encode($shiftResult['errors'] ?? []));
    }

    $shiftId = $shiftResult['data']['id'];
    echo "   [SUKSES] Shift terbuka dengan ID: " . $shiftId . "\n\n";

    // ---- TEST STEP 3: PRE-CHECK STOCKS ----
    echo "3. Mengecek Stok Awal Bahan Baku di Database...\n";
    $rawMaterialModel = new RawMaterialModel();
    $beans = $rawMaterialModel->find('raw-coffee-beans');
    $milk = $rawMaterialModel->find('raw-fresh-milk');

    echo "   • Biji Kopi: " . $beans['current_stock'] . " gr\n";
    echo "   • Susu Segar: " . $milk['current_stock'] . " ml\n\n";

    // ---- TEST STEP 4: CHECKOUT TRANSACTION ----
    echo "4. Menguji Checkout POS (Membeli 2 Cafe Latte Warm)...\n";
    // Cafe Latte (prod-latte) membutuhkan: 18g Biji Kopi & 150ml Susu
    // Membeli 2 Lattes -> total pengurangan: 36g Biji Kopi & 300ml Susu
    $items = [
        [
            'product_id' => 'prod-latte',
            'quantity'   => 2,
            'discount'   => 0
        ]
    ];

    $reqCheckout = mockRequest('POST', [
        'shift_id'       => $shiftId,
        'outlet_id'      => 'outlet-1',
        'items'          => $items,
        'payment_method' => 'cash',
        'amount_paid'    => 100000
    ], [
        'Authorization' => 'Bearer ' . $jwtToken
    ]);
    $reqCheckout->decodedToken = $decodedClaims;

    $posController->initController(
        $reqCheckout,
        Services::response(),
        Services::logger()
    );

    $checkoutResponse = $posController->checkout();
    $checkoutResult = json_decode($checkoutResponse->getBody(), true);

    if (!$checkoutResult['success']) {
        throw new Exception("Gagal checkout: " . ($checkoutResult['message'] ?? json_encode($checkoutResult)) . "\nErrors: " . json_encode($checkoutResult['errors'] ?? []));
    }

    echo "   [SUKSES] Transaksi selesai. Invoice: " . $checkoutResult['invoice_number'] . "\n";
    echo "   • Grand Total: Rp " . number_format($checkoutResult['grand_total'], 2) . "\n";
    echo "   • Kembalian: Rp " . number_format($checkoutResult['change'], 2) . "\n\n";

    // ---- TEST STEP 5: POST-CHECK STOCKS ----
    echo "5. Mengecek Stok Akhir Bahan Baku di Database...\n";
    $beansPost = $rawMaterialModel->find('raw-coffee-beans');
    $milkPost = $rawMaterialModel->find('raw-fresh-milk');

    echo "   • Biji Kopi Awal: " . $beans['current_stock'] . " gr | Akhir: " . $beansPost['current_stock'] . " gr\n";
    echo "   • Susu Segar Awal: " . $milk['current_stock'] . " ml | Akhir: " . $milkPost['current_stock'] . " ml\n";

    // Verification
    $expectedBeans = $beans['current_stock'] - 36;
    $expectedMilk = $milk['current_stock'] - 300;

    if ((float)$beansPost['current_stock'] === (float)$expectedBeans && 
        (float)$milkPost['current_stock'] === (float)$expectedMilk) {
        echo "\n>>> INTEGRASI SUKSES: PENGURANGAN STOK BAHAN BAKU (BOM) BERJALAN DENGAN AKURAT! <<<\n";
    } else {
        echo "\n>>> ERROR VERIFIKASI: Pengurangan stok tidak sesuai ekspektasi! <<<\n";
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
