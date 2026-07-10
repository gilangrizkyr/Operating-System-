<?php

/**
 * USAHAIN Web Auth & Dashboard Integration Test Script
 * This script boots CodeIgniter v4.7.3 and simulates Web session-based Auth and Dashboard rendering.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Web\Auth;
use App\Controllers\Web\Dashboard;
use App\Models\TenantModel;
use App\Models\UserModel;
use App\Models\OutletModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use Config\Services;

// Helper to mock request and start Session
function mockWebRequest(string $method, array $data, array $sessionData = [])
{
    $config = config('App');
    
    // Explicitly construct and mock SiteURI to support redirects and siteUrl() in CLI/test environments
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
    
    // Create request using the siteURI object
    $request = new IncomingRequest($config, $siteURI, 'php://input', new \CodeIgniter\HTTP\UserAgent());
    $request = $request->withMethod($method);
    
    $request->setGlobal('post', $data);
    $request->setGlobal('get', $data);
    $request->setGlobal('request', $data);

    // Instantiate and inject MockSession using ArrayHandler as driver to prevent CLI ini_set/header warnings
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

echo "=== USAHAIN WEB AUTH & DASHBOARD INTEGRATION TEST ===\n\n";

try {
    // ---- STEP 1: CLEAN DUMMY DATA FROM PREVIOUS RUNS ----
    $userModel = new UserModel();
    $tenantModel = new TenantModel();
    $outletModel = new OutletModel();

    $existingUser = $userModel->where('username', 'gilangowner')->first();
    if ($existingUser) {
        echo "Cleaning existing dummy owner/tenant...\n";
        $userModel->delete($existingUser['id']);
        $tenantModel->delete($existingUser['tenant_id']);
    }

    // ---- STEP 2: TEST REGISTRATION ----
    echo "1. Menguji Pendaftaran Bisnis Web (Owner Register)...\n";
    $authController = new Auth();
    
    $regData = [
        'business_name' => 'Kopi Nusantara',
        'business_type' => 'coffee_shop',
        'owner_name'    => 'Gilang Rizky',
        'owner_phone'   => '08123456789',
        'username'      => 'gilangowner',
        'email'         => 'gilang@usahain.com',
        'password'      => 'password123'
    ];
    
    $reqReg = mockWebRequest('POST', $regData);
    $authController->initController($reqReg, Services::response(), Services::logger());
    
    $regResponse = $authController->register();
    
    $statusCode = $regResponse->getStatusCode();
    $redirectUrl = $regResponse->getHeaderLine('Redirect') ?: $regResponse->getHeaderLine('Location');
    
    echo "   • Status Code: " . $statusCode . "\n";
    echo "   • Redirect URL: " . $redirectUrl . "\n";

    // Verify DB
    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    $user = $userModel->where('username', 'gilangowner')->first();
    $outlet = $outletModel->where('tenant_id', $tenant['id'] ?? '')->first();

    if ($tenant && $user && $outlet && $user['role'] === 'owner') {
        echo "   [SUKSES] Tenant, Owner, dan Outlet Utama berhasil disimpan ke database.\n\n";
    } else {
        throw new Exception("Gagal memverifikasi pendaftaran di database.");
    }

    // ---- STEP 3: TEST LOGIN ----
    echo "2. Menguji Login Web (Owner Login)...\n";
    $loginData = [
        'login'    => 'gilangowner',
        'password' => 'password123'
    ];
    
    $reqLogin = mockWebRequest('POST', $loginData);
    $authController->initController($reqLogin, Services::response(), Services::logger());
    
    $loginResponse = $authController->login();
    
    $loginStatus = $loginResponse->getStatusCode();
    $loginRedirect = $loginResponse->getHeaderLine('Redirect') ?: $loginResponse->getHeaderLine('Location');
    
    echo "   • Status Code: " . $loginStatus . "\n";
    echo "   • Redirect URL: " . $loginRedirect . "\n";

    // Check Session values
    $session = Services::session();
    if ($session->get('isLoggedIn') === true && 
        $session->get('role') === 'owner' &&
        $session->get('business_name') === 'Kopi Nusantara') {
        echo "   [SUKSES] Session berhasil diset untuk pengguna logged-in.\n\n";
    } else {
        throw new Exception("Session tidak ter-set dengan benar.");
    }

    // ---- STEP 4: TEST DASHBOARD INDEX ----
    echo "3. Menguji Render Dasbor Utama (Owner Dashboard)...\n";
    $dashboardController = new Dashboard();
    
    // Mock web request with populated session data
    $sessionData = [
        'isLoggedIn'    => true,
        'user_id'       => $user['id'],
        'tenant_id'     => $tenant['id'],
        'role'          => 'owner',
        'full_name'     => 'Gilang Rizky',
        'business_name' => 'Kopi Nusantara'
    ];
    
    $reqDash = mockWebRequest('GET', [], $sessionData);
    $dashboardController->initController($reqDash, Services::response(), Services::logger());
    
    $dashResponse = $dashboardController->index();
    $dashBody = is_string($dashResponse) ? $dashResponse : $dashResponse->getBody();

    // Verify statistics are displayed in output body HTML
    if (strpos($dashBody, 'Selamat Datang, Gilang Rizky!') !== false &&
        strpos($dashBody, 'Kopi Nusantara') !== false &&
        strpos($dashBody, 'AI Business Co-Pilot Advisor') !== false) {
        echo "   [SUKSES] Dasbor utama berhasil di-render dengan nama Owner, Bisnis, dan Widget AI.\n";
        echo "   • Jumlah Cabang Terdeteksi: " . (strpos($dashBody, 'Outlet Utama - Kopi Nusantara') !== false ? '1 (Benar)' : '0 (Salah)') . "\n\n";
        
        echo ">>> INTEGRASI WEB AUTH DAN DASBOR SUKSES! <<<\n";
    } else {
        throw new Exception("Output HTML dasbor tidak mengandung informasi yang diharapkan.");
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
