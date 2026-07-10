<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\OutletModel;
use App\Models\ProductModel;
use App\Models\CashShiftModel;

class Pos extends BaseController
{
    public function index()
    {
        $tenantId = session()->get('tenant_id');
        $userId = session()->get('user_id');

        if (!$tenantId || !$userId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $outletModel = new OutletModel();
        $productModel = new ProductModel();
        $cashShiftModel = new CashShiftModel();

        // 1. Get all outlets of tenant
        $outlets = $outletModel->where('tenant_id', $tenantId)->findAll();

        // 2. Check if user has an active shift
        $activeShift = $cashShiftModel->where('tenant_id', $tenantId)
                                      ->where('user_id', $userId)
                                      ->where('status', 'open')
                                      ->first();

        // 3. Fetch products
        // Note: products has is_active? Wait! Let's check ProductModel.php or migration to see if is_active exists.
        // Actually, the migration has no is_active column. Let's select all products.
        $products = $productModel->where('tenant_id', $tenantId)->findAll();

        // 4. Extract unique categories dynamically from products
        $categories = [];
        foreach ($products as $prod) {
            if (!empty($prod['category']) && !in_array($prod['category'], $categories, true)) {
                $categories[] = $prod['category'];
            }
        }

        // 5. Fetch customers for CRM loyalty selection
        $customerModel = new \App\Models\CustomerModel();
        $customers = $customerModel->where('tenant_id', $tenantId)->orderBy('name', 'ASC')->findAll();

        $data = [
            'title'       => 'Point of Sale (POS)',
            'outlets'     => $outlets,
            'activeShift' => $activeShift,
            'products'    => $products,
            'categories'  => $categories,
            'customers'   => $customers
        ];

        return view('pos/index', $data);
    }
}
