<?php

/**
 * USAHAIN Inventory Flow Integration Test Script
 * Boots CodeIgniter v4.7.3 and tests the Inventory dashboard rendering, Unit creation, Raw Material creation,
 * Product creation, Recipe linking, and Stock Opname adjustment with automatic Audit Logging.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Controllers\Web\Inventory as WebInventory;
use App\Models\TenantModel;
use App\Models\UserModel;
use App\Models\UnitModel;
use App\Models\RawMaterialModel;
use App\Models\ProductModel;
use App\Models\RecipeModel;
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

echo "=== USAHAIN INVENTORY FLOW INTEGRATION TEST ===\n\n";

try {
    // ---- STEP 1: RESOLVE TENANT & OWNER USER ----
    $tenantModel = new TenantModel();
    $userModel = new UserModel();
    $unitModel = new UnitModel();
    $rawMaterialModel = new RawMaterialModel();
    $productModel = new ProductModel();
    $recipeModel = new RecipeModel();
    $auditLogModel = new AuditLogModel();

    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    if (!$tenant) {
        throw new Exception("Tenant 'Kopi Nusantara' tidak ditemukan. Jalankan test_web_auth.php terlebih dahulu.");
    }

    $user = $userModel->where('username', 'gilangowner')->first();

    echo "Found Tenant: " . $tenant['business_name'] . " (" . $tenant['id'] . ")\n";
    echo "Found Owner User: " . $user['full_name'] . " (" . $user['id'] . ")\n\n";

    // Clean existing inventory items of this tenant to start fresh
    $productIds = $productModel->where('tenant_id', $tenant['id'])->findColumn('id') ?: ['none'];
    $recipeModel->whereIn('product_id', $productIds)->delete();
    
    $productModel->where('tenant_id', $tenant['id'])->delete();
    $rawMaterialModel->where('tenant_id', $tenant['id'])->delete();
    $unitModel->where('tenant_id', $tenant['id'])->delete();
    $auditLogModel->where('tenant_id', $tenant['id'])->delete();

    // Session data payload for authenticated web actions
    $sessionData = [
        'isLoggedIn'    => true,
        'user_id'       => $user['id'],
        'tenant_id'     => $tenant['id'],
        'role'          => 'owner',
        'full_name'     => $user['full_name'],
        'business_name' => $tenant['business_name']
    ];

    $webInventory = new WebInventory();

    // ---- STEP 2: CREATE UOM (SATUAN) ----
    echo "1. Menguji Penambahan Satuan Ukur Baru (Save Unit)...\n";
    $unitData = [
        'name' => 'Gram',
        'abbreviation' => 'gr'
    ];
    $reqUnit = mockWebRequest('POST', $unitData, $sessionData);
    $webInventory->initController($reqUnit, Services::response(), Services::logger());
    
    $resUnit = $webInventory->saveUnit();
    $insertedUnit = $unitModel->where('tenant_id', $tenant['id'])->where('abbreviation', 'gr')->first();

    if ($insertedUnit) {
        echo "   [SUKSES] Satuan '" . $insertedUnit['name'] . "' (" . $insertedUnit['abbreviation'] . ") berhasil ditambahkan.\n\n";
    } else {
        throw new Exception("Gagal menambahkan satuan ukur.");
    }

    // ---- STEP 3: CREATE RAW MATERIAL (BAHAN BAKU) ----
    echo "2. Menguji Penambahan Bahan Baku Baru (Save Raw Material)...\n";
    $rawData = [
        'name'          => 'Biji Kopi Toraja',
        'sku'           => 'RAW-KPT-01',
        'unit_id'       => $insertedUnit['id'],
        'min_stock'     => 10.00,
        'average_cost'  => 120.00,
        'current_stock' => 500.00
    ];
    $reqRaw = mockWebRequest('POST', $rawData, $sessionData);
    $webInventory->initController($reqRaw, Services::response(), Services::logger());

    $resRaw = $webInventory->saveRawMaterial();
    $insertedRaw = $rawMaterialModel->where('tenant_id', $tenant['id'])->where('sku', 'RAW-KPT-01')->first();

    if ($insertedRaw && (float)$insertedRaw['current_stock'] === 500.00) {
        echo "   [SUKSES] Bahan baku '" . $insertedRaw['name'] . "' berhasil ditambahkan dengan stok awal 500 gr.\n\n";
    } else {
        throw new Exception("Gagal menambahkan bahan baku.");
    }

    // ---- STEP 4: CREATE PRODUCT (PRODUK JADI) ----
    echo "3. Menguji Penambahan Produk Jadi Tanpa Stock Tracking / Menggunakan Resep (Save Product)...\n";
    $prodData = [
        'name'           => 'Espresso Solo',
        'sku'            => 'PRD-ESP-01',
        'barcode'        => '12345678',
        'category'       => 'Minuman',
        'price'          => 15000.00,
        'is_track_stock' => 0 // uses recipe
    ];
    $reqProd = mockWebRequest('POST', $prodData, $sessionData);
    $webInventory->initController($reqProd, Services::response(), Services::logger());

    $resProd = $webInventory->saveProduct();
    $insertedProd = $productModel->where('tenant_id', $tenant['id'])->where('sku', 'PRD-ESP-01')->first();

    if ($insertedProd && (int)$insertedProd['is_track_stock'] === 0) {
        echo "   [SUKSES] Produk jadi '" . $insertedProd['name'] . "' berhasil ditambahkan.\n\n";
    } else {
        throw new Exception("Gagal menambahkan produk jadi.");
    }

    // ---- STEP 5: CREATE RECIPE (BOM COMPOSITION) ----
    echo "4. Menguji Penghubungan Bahan Baku sebagai Resep Produk Jadi (Save Recipe / BOM)...\n";
    $recipeData = [
        'product_id'        => $insertedProd['id'],
        'raw_material_id'   => $insertedRaw['id'],
        'quantity_required' => 15.000 // 15 grams per espresso shot
    ];
    $reqRec = mockWebRequest('POST', $recipeData, $sessionData);
    $webInventory->initController($reqRec, Services::response(), Services::logger());

    $resRec = $webInventory->saveRecipe();
    $insertedRec = $recipeModel->where('product_id', $insertedProd['id'])
                               ->where('raw_material_id', $insertedRaw['id'])
                               ->first();

    if ($insertedRec && (float)$insertedRec['quantity_required'] === 15.000) {
        echo "   [SUKSES] Resep berhasil dihubungkan. 1 shot " . $insertedProd['name'] . " membutuhkan " . $insertedRec['quantity_required'] . " gr " . $insertedRaw['name'] . ".\n\n";
    } else {
        throw new Exception("Gagal menambahkan komposisi resep.");
    }

    // ---- STEP 6: RENDER INVENTORY VIEW ----
    echo "5. Menguji Render Halaman Dasbor Inventori...\n";
    $reqIndex = mockWebRequest('GET', [], $sessionData);
    $webInventory->initController($reqIndex, Services::response(), Services::logger());
    $htmlIndex = $webInventory->index();

    if (strpos($htmlIndex, 'Biji Kopi Toraja') !== false && 
        strpos($htmlIndex, 'Espresso Solo') !== false && 
        strpos($htmlIndex, '15.000') !== false) {
        echo "   [SUKSES] Dasbor inventori berhasil dirender dengan produk, bahan baku, dan resep lengkap.\n\n";
    } else {
        throw new Exception("Halaman dasbor inventori gagal menyajikan data terdaftar.");
    }

    // ---- STEP 7: STOCK OPNAME ADJUSTMENT ----
    echo "6. Menguji Penyesuaian Stok Fisik / Stok Opname (Save Stock Opname)...\n";
    
    // Adjust Biji Kopi Toraja actual stock to 480 gr (system shows 500 gr, discrepancy is -20 gr)
    $opnameData = [
        'item_type'  => 'raw_material',
        'item_id'    => $insertedRaw['id'],
        'actual_qty' => 480.00,
        'notes'      => 'Biji kopi tumpah sekitar 20 gram saat penyaringan'
    ];
    $reqOpname = mockWebRequest('POST', $opnameData, $sessionData);
    $webInventory->initController($reqOpname, Services::response(), Services::logger());

    $resOpname = $webInventory->saveStockOpname();

    // Verify DB update
    $updatedRaw = $rawMaterialModel->find($insertedRaw['id']);
    echo "   • Stok Awal: " . $insertedRaw['current_stock'] . " gr\n";
    echo "   • Stok Fisik Aktual: " . $updatedRaw['current_stock'] . " gr\n";
    
    if ((float)$updatedRaw['current_stock'] === 480.00) {
        echo "   [SUKSES] Stok aktual bahan baku berhasil disesuaikan di database.\n";
    } else {
        throw new Exception("Stok opname gagal memperbarui database.");
    }

    // Verify Audit Log Entry
    $log = $auditLogModel->where('tenant_id', $tenant['id'])
                         ->where('action', 'stock_opname_raw_material')
                         ->first();
    
    if ($log && strpos($log['description'], 'Biji Kopi Toraja') !== false && strpos($log['description'], 'tumpah') !== false) {
        echo "   [SUKSES] Log audit pencatatan stok opname tersimpan secara lengkap di database.\n";
        echo "   • Deskripsi Log: " . $log['description'] . "\n\n";
        
        echo ">>> ALUR MANAJEMEN INVENTORI, BOM, DAN STOK OPNAME SELESAI DIVALIDASI! <<<\n";
    } else {
        throw new Exception("Log audit penyesuaian stok opname tidak tercatat dengan benar.");
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
