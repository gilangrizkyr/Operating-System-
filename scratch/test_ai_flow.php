<?php

/**
 * USAHAIN AI Co-Pilot Integration Test Script
 * Boots CodeIgniter v4.7.3 and tests the AI Co-Pilot chat engine, including
 * revenue analysis, leakage scans, auto-generated campaign text, and stock forecasts.
 */

// 1. Boot CodeIgniter 4 Environment
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');

require __DIR__ . '/../app/Config/Paths.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';

// Initialize console mode
\CodeIgniter\Boot::bootConsole($paths);

use App\Domain\AI\Services\AiCoPilotService;
use App\Models\TenantModel;
use App\Models\UserModel;
use App\Models\RawMaterialModel;
use App\Models\UnitModel;

echo "=== USAHAIN AI CO-PILOT FLOW INTEGRATION TEST ===\n\n";

try {
    $tenantModel = new TenantModel();
    $userModel = new UserModel();
    $rawModel = new RawMaterialModel();
    $unitModel = new UnitModel();

    $tenant = $tenantModel->where('business_name', 'Kopi Nusantara')->first();
    if (!$tenant) {
        throw new Exception("Tenant 'Kopi Nusantara' tidak ditemukan. Jalankan test_web_auth.php terlebih dahulu.");
    }

    $user = $userModel->where('username', 'gilangowner')->first();

    echo "Found Tenant: " . $tenant['business_name'] . " (" . $tenant['id'] . ")\n";
    echo "Found Owner User: " . $user['full_name'] . " (" . $user['id'] . ")\n\n";

    // Setup some mock raw materials if empty so forecasting test doesn't fail
    $raws = $rawModel->where('tenant_id', $tenant['id'])->findAll();
    if (empty($raws)) {
        $unit = $unitModel->where('tenant_id', $tenant['id'])->first();
        if (!$unit) {
            $unitId = 'unit-' . uniqid();
            $unitModel->insert([
                'id' => $unitId,
                'tenant_id' => $tenant['id'],
                'name' => 'Gram',
                'abbreviation' => 'gr'
            ]);
        } else {
            $unitId = $unit['id'];
        }

        $rawModel->insert([
            'id' => 'raw-' . uniqid(),
            'tenant_id' => $tenant['id'],
            'name' => 'Biji Kopi Toraja',
            'sku' => 'RAW-ESP-01',
            'unit_id' => $unitId,
            'min_stock' => 50.00,
            'current_stock' => 300.00,
            'average_cost' => 150.00
        ]);
    }

    $aiService = new AiCoPilotService();

    // ---- TEST 1: SALES ANALYSIS ----
    echo "1. Menguji Analisis Omzet & Rekomendasi Bisnis...\n";
    $resSales = $aiService->processMessage($tenant['id'], 'Tolong analisis omzet outlet saya');
    
    if (strpos($resSales['reply'], 'ANALISIS TREN PENJUALAN') !== false && 
        strpos($resSales['reply'], 'REKOMENDASI TAKTIS') !== false) {
        echo "   [SUKSES] Respons analisis penjualan terformat lengkap.\n";
        echo "   • Cuplikan Respons:\n" . substr($resSales['reply'], 0, 180) . "...\n\n";
    } else {
        throw new Exception("Format respons analisis omzet tidak sesuai.");
    }

    // ---- TEST 2: LEAKAGE DETECTION ----
    echo "2. Menguji Analisis Kebocoran Kas & Opname...\n";
    $resLeak = $aiService->processMessage($tenant['id'], 'Apakah ada kebocoran atau selisih opname?');

    if (strpos($resLeak['reply'], 'DETEKSI KEBOCORAN KAS') !== false) {
        echo "   [SUKSES] Respons pemindaian kebocoran berhasil dihasilkan.\n";
        echo "   • Cuplikan Respons:\n" . substr($resLeak['reply'], 0, 180) . "...\n\n";
    } else {
        throw new Exception("Format respons deteksi kebocoran tidak sesuai.");
    }

    // ---- TEST 3: MARKETING CAMPAIGN ----
    echo "3. Menguji Pembuatan Draf Kampanye WhatsApp Promo...\n";
    $resPromo = $aiService->processMessage($tenant['id'], 'Buatkan promo WA untuk produk kopi');

    if (strpos($resPromo['reply'], 'AUTO-GENERATOR KAMPANYE WHATSAPP') !== false &&
        strpos($resPromo['reply'], 'PROMO SPESIAL') !== false) {
        echo "   [SUKSES] Draf kampanye promo WhatsApp berhasil digenerate.\n";
        echo "   • Cuplikan Respons:\n" . substr($resPromo['reply'], 0, 180) . "...\n\n";
    } else {
        throw new Exception("Format respons generator kampanye promo tidak sesuai.");
    }

    // ---- TEST 4: STOCK FORECASTING ----
    echo "4. Menguji Peramalan Masa Pakai Stok Bahan Baku...\n";
    $resForecast = $aiService->processMessage($tenant['id'], 'Kapan stok saya habis?');

    if (strpos($resForecast['reply'], 'PERAMALAN OPERASIONAL STOK') !== false &&
        strpos($resForecast['reply'], 'Estimasi Sisa Hari') !== false) {
        echo "   [SUKSES] Peramalan stok bahan baku berhasil dikalkulasikan.\n";
        echo "   • Cuplikan Respons:\n" . substr($resForecast['reply'], 0, 180) . "...\n\n";
        
        echo ">>> ALUR AI CO-PILOT ADVISOR BERHASIL DIVALIDASI! <<<\n";
    } else {
        throw new Exception("Format respons peramalan stok tidak sesuai.");
    }

} catch (Exception $e) {
    echo "\n[ERROR PENGUJIAN] " . $e->getMessage() . "\n";
}
