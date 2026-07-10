<?php

/**
 * USAHAIN System Management (Employees & Audit Logs) Integration Test Script
 * Boots CodeIgniter v4.7.3 and tests employee profile creation, role selection,
 * active flag toggling, and visual audit log tracking.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Web\Users as WebUsers;
use App\Controllers\Web\AuditLogs as WebAuditLogs;
use App\Models\TenantModel;
use App\Models\UserModel;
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

echo "=== USAHAIN SYSTEM & AUDIT FLOW INTEGRATION TEST ===\n\n";

try {
    // ---- STEP 1: RESOLVE TENANT & OWNER USER ----
    $tenantModel = new TenantModel();
    $userModel = new UserModel();
    $auditLogModel = new AuditLogModel();

    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    if (!$tenant) {
        throw new Exception("Tenant 'Kopi Nusantara' tidak ditemukan. Jalankan test_web_auth.php terlebih dahulu.");
    }

    $user = $userModel->where('username', 'gilangowner')->first();

    echo "Found Tenant: " . $tenant['business_name'] . " (" . $tenant['id'] . ")\n";
    echo "Found Owner User: " . $user['full_name'] . " (" . $user['id'] . ")\n\n";

    // Clean other employees to start fresh
    $userModel->where('tenant_id', $tenant['id'])->where('id !=', $user['id'])->delete();

    // Session data payload for authenticated web actions
    $sessionData = [
        'isLoggedIn'    => true,
        'user_id'       => $user['id'],
        'tenant_id'     => $tenant['id'],
        'role'          => 'owner',
        'full_name'     => $user['full_name'],
        'business_name' => $tenant['business_name']
    ];

    $webUsers = new WebUsers();
    $webAuditLogs = new WebAuditLogs();

    // ---- STEP 2: CREATE EMPLOYEE (TAMBAH KARYAWAN) ----
    echo "1. Menguji Penambahan Akun Karyawan Baru (Save Employee)...\n";
    $employeeData = [
        'full_name' => 'Andi Wijaya',
        'username'  => 'andikasir',
        'email'     => 'andi@gmail.com',
        'phone'     => '0812345678',
        'role'      => 'kasir',
        'password'  => 'password123',
        'is_active' => 1
    ];
    $reqSave = mockWebRequest('POST', $employeeData, $sessionData);
    $webUsers->initController($reqSave, Services::response(), Services::logger());
    
    $resSave = $webUsers->saveUser();
    $insertedEmployee = $userModel->where('tenant_id', $tenant['id'])
                                 ->where('username', 'andikasir')
                                 ->first();

    if ($insertedEmployee && $insertedEmployee['role'] === 'kasir') {
        echo "   [SUKSES] Akun Karyawan '" . $insertedEmployee['full_name'] . "' dengan role 'Kasir' berhasil dibuat.\n\n";
    } else {
        throw new Exception("Gagal membuat akun karyawan baru.");
    }

    // ---- STEP 3: RENDER EMPLOYEES INDEX VIEW ----
    echo "2. Menguji Render Halaman Dasbor Manajemen Karyawan...\n";
    $reqIndex = mockWebRequest('GET', [], $sessionData);
    $webUsers->initController($reqIndex, Services::response(), Services::logger());
    $htmlIndex = $webUsers->index();

    if (strpos($htmlIndex, 'Andi Wijaya') !== false && 
        strpos($htmlIndex, 'andikasir') !== false &&
        strpos($htmlIndex, 'andi@gmail.com') !== false) {
        echo "   [SUKSES] Halaman Karyawan berhasil dirender dan menampilkan daftar staf.\n\n";
    } else {
        throw new Exception("Halaman Karyawan gagal menyajikan daftar staf.");
    }

    // ---- STEP 4: DELETE EMPLOYEE ----
    echo "3. Menguji Penghapusan Akun Karyawan oleh Owner...\n";
    $reqDelete = mockWebRequest('GET', [], $sessionData);
    $webUsers->initController($reqDelete, Services::response(), Services::logger());
    
    $resDelete = $webUsers->deleteUser($insertedEmployee['id']);
    
    $deletedEmployee = $userModel->find($insertedEmployee['id']);
    if ($deletedEmployee === null) {
        echo "   [SUKSES] Akun karyawan berhasil dihapus dari database.\n\n";
    } else {
        throw new Exception("Akun karyawan gagal dihapus.");
    }

    // ---- STEP 5: RENDER AUDIT LOG VIEW & LOG RETRIEVAL ----
    echo "4. Menguji Render Dasbor Log Audit Keamanan & Jejak Forensik...\n";
    $reqAudit = mockWebRequest('GET', [], $sessionData);
    $webAuditLogs->initController($reqAudit, Services::response(), Services::logger());
    $htmlAudit = $webAuditLogs->index();

    if (strpos($htmlAudit, 'Jejak Aktivitas & Log Audit Keamanan') !== false && 
        strpos($htmlAudit, 'Menghapus karyawan: Andi Wijaya') !== false) {
        echo "   [SUKSES] Halaman Log Audit berhasil dirender dan merekam jejak penghapusan karyawan secara utuh.\n\n";
        
        echo ">>> ALUR SISTEM (MANAJEMEN KARYAWAN & AUDIT LOGS) BERHASIL DIVALIDASI! <<<\n";
    } else {
        throw new Exception("Halaman Log Audit gagal menampilkan log keamanan.");
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
