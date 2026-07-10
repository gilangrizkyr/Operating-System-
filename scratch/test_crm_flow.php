<?php

/**
 * USAHAIN CRM & Loyalty Points Integration Test Script
 * Boots CodeIgniter v4.7.3 and tests the CRM dashboard, customer registration,
 * points adjustment (add/deduct), deletion, and audit logging.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Web\Crm as WebCrm;
use App\Models\TenantModel;
use App\Models\UserModel;
use App\Models\CustomerModel;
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

echo "=== USAHAIN CRM & LOYALTY FLOW INTEGRATION TEST ===\n\n";

try {
    // ---- STEP 1: RESOLVE TENANT & OWNER USER ----
    $tenantModel = new TenantModel();
    $userModel = new UserModel();
    $customerModel = new CustomerModel();
    $auditLogModel = new AuditLogModel();

    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    if (!$tenant) {
        throw new Exception("Tenant 'Kopi Nusantara' tidak ditemukan. Jalankan test_web_auth.php terlebih dahulu.");
    }

    $user = $userModel->where('username', 'gilangowner')->first();

    echo "Found Tenant: " . $tenant['business_name'] . " (" . $tenant['id'] . ")\n";
    echo "Found Owner User: " . $user['full_name'] . " (" . $user['id'] . ")\n\n";

    // Clean existing customers for this tenant to start fresh
    $customerModel->where('tenant_id', $tenant['id'])->delete();

    // Session data payload for authenticated web actions
    $sessionData = [
        'isLoggedIn'    => true,
        'user_id'       => $user['id'],
        'tenant_id'     => $tenant['id'],
        'role'          => 'owner',
        'full_name'     => $user['full_name'],
        'business_name' => $tenant['business_name']
    ];

    $webCrm = new WebCrm();

    // ---- STEP 2: CREATE CUSTOMER (REGISTRASI PELANGGAN) ----
    echo "1. Menguji Registrasi Pelanggan Baru (Save Customer)...\n";
    $custData = [
        'name'   => 'Budi Santoso',
        'phone'  => '08123456789',
        'email'  => 'budi@gmail.com',
        'points' => 50
    ];
    $reqSave = mockWebRequest('POST', $custData, $sessionData);
    $webCrm->initController($reqSave, Services::response(), Services::logger());
    
    $resSave = $webCrm->saveCustomer();
    $insertedCustomer = $customerModel->where('tenant_id', $tenant['id'])
                                      ->where('phone', '08123456789')
                                      ->first();

    if ($insertedCustomer && (int)$insertedCustomer['points'] === 50) {
        echo "   [SUKSES] Pelanggan '" . $insertedCustomer['name'] . "' dengan " . $insertedCustomer['points'] . " poin loyalitas berhasil disimpan.\n\n";
    } else {
        throw new Exception("Gagal mendaftarkan pelanggan baru.");
    }

    // ---- STEP 3: RENDER CRM / INDEX VIEW ----
    echo "2. Menguji Render Halaman Dasbor CRM & Statistik Poin...\n";
    $reqIndex = mockWebRequest('GET', [], $sessionData);
    $webCrm->initController($reqIndex, Services::response(), Services::logger());
    $htmlIndex = $webCrm->index();

    if (strpos($htmlIndex, 'Budi Santoso') !== false && 
        strpos($htmlIndex, '08123456789') !== false &&
        strpos($htmlIndex, '50 Poin') !== false) {
        echo "   [SUKSES] Halaman CRM berhasil dirender dan menyajikan profil pelanggan.\n\n";
    } else {
        throw new Exception("Halaman CRM gagal menampilkan data pelanggan.");
    }

    // ---- STEP 4: ADJUST POINTS ----
    echo "3. Menguji Penambahan Poin Loyalitas (Adjust Points API)...\n";
    $adjustData = [
        'id'            => $insertedCustomer['id'],
        'points_to_add' => 25 // add 25 points
    ];
    $reqAdjust = mockWebRequest('POST', $adjustData, $sessionData);
    $webCrm->initController($reqAdjust, Services::response(), Services::logger());
    
    $resAdjust = $webCrm->addPoints();
    
    $updatedCustomer = $customerModel->find($insertedCustomer['id']);
    echo "   • Poin Awal: " . $insertedCustomer['points'] . "\n";
    echo "   • Poin Baru Setelah Penyesuaian (+25): " . $updatedCustomer['points'] . "\n";
    
    if ((int)$updatedCustomer['points'] === 75) {
        echo "   [SUKSES] Poin loyalitas pelanggan berhasil ditingkatkan menjadi 75.\n\n";
    } else {
        throw new Exception("Poin loyalitas gagal disesuaikan.");
    }

    // ---- STEP 5: TEST CAMPAIGN VIEW AND AI GENERATION ----
    echo "4. Menguji Halaman & Integrasi AI Campaign Composer...\n";
    
    // Test index campaign view render
    $reqCampIndex = mockWebRequest('GET', [], $sessionData);
    $webCrm->initController($reqCampIndex, Services::response(), Services::logger());
    $htmlCamp = $webCrm->campaign();

    if (strpos($htmlCamp, 'AI Campaign Composer') !== false && strpos($htmlCamp, 'Pilih Penerima (Audience)') !== false) {
        echo "   [SUKSES] Halaman AI Campaign Composer berhasil dirender.\n";
    } else {
        throw new Exception("Halaman AI Campaign Composer gagal dirender.");
    }

    // Test AI Copywriting Generation Endpoint
    $reqGenerate = mockWebRequest('POST', ['segment' => 'all'], $sessionData);
    $webCrm->initController($reqGenerate, Services::response(), Services::logger());
    $resGenerate = $webCrm->generateCampaign();
    
    $genJson = json_decode($resGenerate->getBody(), true);
    if ($genJson && $genJson['success'] === true && !empty($genJson['message'])) {
        echo "   [SUKSES] AI Copywriting berhasil digenerate: \"" . substr($genJson['message'], 0, 50) . "...\"\n";
    } else {
        throw new Exception("Pemicuan generator AI Copywriting gagal.");
    }

    // ---- STEP 6: SEND BROADCAST CAMPAIGN & VERIFY LOGS ----
    echo "5. Menguji Pengiriman Broadcast & Log WhatsApp Gateway...\n";
    
    $broadcastData = [
        'message' => $genJson['message'],
        'customers' => [$updatedCustomer['id']]
    ];
    $reqSend = mockWebRequest('POST', $broadcastData, $sessionData);
    $webCrm->initController($reqSend, Services::response(), Services::logger());
    $resSend = $webCrm->sendCampaign();

    // Verify WhatsApp log was created and appended to
    $waLogFile = WRITEPATH . 'logs/whatsapp.log';
    if (file_exists($waLogFile) && strpos(file_get_contents($waLogFile), $updatedCustomer['phone']) !== false) {
        echo "   [SUKSES] Pesan broadcast WhatsApp tercatat secara valid di whatsapp.log.\n";
    } else {
        throw new Exception("Pesan broadcast gagal direkam di log pengiriman WhatsApp.");
    }

    // ---- STEP 7: DELETE CUSTOMER & LOG AUDIT CHECK ----
    echo "6. Menguji Penghapusan Pelanggan & Pencatatan Audit Log...\n";
    $reqDelete = mockWebRequest('GET', [], $sessionData);
    $webCrm->initController($reqDelete, Services::response(), Services::logger());
    
    $resDelete = $webCrm->deleteCustomer($insertedCustomer['id']);
    
    $deletedCustomer = $customerModel->find($insertedCustomer['id']);
    if ($deletedCustomer === null) {
        echo "   [SUKSES] Profil pelanggan berhasil dihapus dari database.\n";
    } else {
        throw new Exception("Data pelanggan gagal dihapus.");
    }

    $log = $auditLogModel->where('tenant_id', $tenant['id'])
                         ->where('action', 'delete_customer')
                         ->orderBy('id', 'DESC')
                         ->first();

    if ($log && strpos($log['description'], 'Budi Santoso') !== false) {
        echo "   [SUKSES] Audit log penghapusan pelanggan tersimpan secara lengkap.\n";
        echo "   • Deskripsi Log: " . $log['description'] . "\n\n";
        
        echo ">>> ALUR CRM & LOYALTY POINTS BERHASIL DIVALIDASI! <<<\n";
    } else {
        throw new Exception("Audit log tidak mencatat penghapusan pelanggan.");
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
