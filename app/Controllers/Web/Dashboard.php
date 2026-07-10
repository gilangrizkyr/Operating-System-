<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\OutletModel;
use App\Models\ProductModel;
use App\Models\CashShiftModel;
use App\Models\TransactionModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $tenantId = session()->get('tenant_id');

        if (!$tenantId) {
            return redirect()->to('/login');
        }

        $outletModel = new OutletModel();
        $productModel = new ProductModel();
        $cashShiftModel = new CashShiftModel();
        $transactionModel = new TransactionModel();

        // 1. Fetch counts
        $outletsCount = $outletModel->where('tenant_id', $tenantId)->countAllResults();
        $productsCount = $productModel->where('tenant_id', $tenantId)->countAllResults();
        
        $shiftsCount = $cashShiftModel->where('tenant_id', $tenantId)
                                      ->where('status', 'open')
                                      ->countAllResults();

        $transactionsCount = $transactionModel->where('tenant_id', $tenantId)->countAllResults();

        // 2. Fetch all outlets
        $outlets = $outletModel->where('tenant_id', $tenantId)->findAll();

        $data = [
            'title'              => 'Dasbor Utama',
            'outletsCount'      => $outletsCount,
            'productsCount'      => $productsCount,
            'shiftsCount'        => $shiftsCount,
            'transactionsCount'  => $transactionsCount,
            'outlets'            => $outlets
        ];

        return view('dashboard/index', $data);
    }
}
