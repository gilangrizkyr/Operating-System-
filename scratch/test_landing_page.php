<?php

/**
 * USAHAIN Landing Page Test Script
 * Boots CodeIgniter v4.7.3 and tests the landing page loading.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Home;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Services;

// Helper to mock request and start Session
function mockLandingRequest(array $sessionData = [])
{
    $config = config('App');
    $siteURI = new \CodeIgniter\HTTP\SiteURI($config);
    Services::injectMock('uri', $siteURI);
    
    $_GET = [];
    $_POST = [];
    $_REQUEST = [];
    
    $request = new IncomingRequest($config, $siteURI, 'php://input', new \CodeIgniter\HTTP\UserAgent());
    $request = $request->withMethod('GET');
    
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

echo "=== USAHAIN LANDING PAGE FLOW TEST ===\n\n";

try {
    $home = new Home();

    // ---- STEP 1: TEST GUEST VISITS ROOT '/' ----
    echo "1. Menguji Akses Root '/' sebagai Tamu (Guest)...\n";
    $reqGuest = mockLandingRequest([]);
    $home->initController($reqGuest, Services::response(), Services::logger());
    $htmlOutput = $home->index();

    if ($htmlOutput instanceof \CodeIgniter\HTTP\RedirectResponse) {
        throw new Exception("Seharusnya Guest tidak diredirect!");
    }

    if (strpos($htmlOutput, 'Operating System') !== false && 
        strpos($htmlOutput, 'Mengapa Memilih Usahain?') !== false &&
        strpos($htmlOutput, 'Pilihan Paket Langganan Sesuai Skala') !== false) {
        echo "   [SUKSES] Landing page berhasil dirender dengan konten promosi yang sesuai.\n\n";
    } else {
        throw new Exception("Konten Landing Page tidak sesuai.");
    }

    // ---- STEP 2: TEST LOGGED IN USER VISITS ROOT '/' ----
    echo "2. Menguji Akses Root '/' sebagai Pengguna Terautentikasi (Logged In)...\n";
    $reqLogged = mockLandingRequest([
        'isLoggedIn' => true,
        'user_id' => 'user-test',
        'tenant_id' => 'tenant-test'
    ]);
    $home->initController($reqLogged, Services::response(), Services::logger());
    $response = $home->index();

    if ($response instanceof \CodeIgniter\HTTP\RedirectResponse) {
        echo "   [SUKSES] Pengguna terautentikasi otomatis dialihkan ke /dashboard.\n\n";
    } else {
        throw new Exception("Seharusnya Logged In user diredirect!");
    }

    echo ">>> ALUR LANDING PAGE BERHASIL DIVALIDASI! <<<\n";

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
