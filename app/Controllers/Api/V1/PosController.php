<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Models\CashShiftModel;
use App\Models\OutletModel;
use App\Domain\POS\Services\TransactionService;
use Exception;

class PosController extends BaseController
{
    /**
     * Helper to authenticate via JWT or Web Session fallback
     */
    private function getAuthCredentials()
    {
        $decodedToken = $this->request->decodedToken ?? null;
        if ($decodedToken) {
            return [
                'tenant_id' => $decodedToken['tenant_id'],
                'user_id'   => $decodedToken['sub']
            ];
        }

        // Web session fallback
        $tenantId = session()->get('tenant_id');
        $userId = session()->get('user_id');

        if ($tenantId && $userId) {
            return [
                'tenant_id' => $tenantId,
                'user_id'   => $userId
            ];
        }

        return null;
    }

    public function openShift()
    {
        $rules = [
            'outlet_id'  => 'required|min_length[3]',
            'cash_start' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Input tidak valid.',
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $auth = $this->getAuthCredentials();
        if (!$auth) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi tidak valid atau kadaluwarsa.'
            ]);
        }

        $tenantId = $auth['tenant_id'];
        $userId = $auth['user_id'];

        $outletId = $this->request->getVar('outlet_id');
        $cashStart = (float)$this->request->getVar('cash_start');

        // Check if outlet belongs to tenant
        $outletModel = new OutletModel();
        $outlet = $outletModel->where('tenant_id', $tenantId)->find($outletId);

        if (!$outlet) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Outlet tidak ditemukan atau bukan milik bisnis Anda.'
            ]);
        }

        // Check if user already has an open shift in this outlet
        $cashShiftModel = new CashShiftModel();
        $existingShift = $cashShiftModel->where('tenant_id', $tenantId)
                                        ->where('outlet_id', $outletId)
                                        ->where('user_id', $userId)
                                        ->where('status', 'open')
                                        ->first();

        if ($existingShift) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Shift kasir sudah terbuka.',
                'data'    => $existingShift
            ]);
        }

        $shiftId = 'shf-' . uniqid();
        $shiftData = [
            'id'              => $shiftId,
            'tenant_id'       => $tenantId,
            'outlet_id'       => $outletId,
            'user_id'         => $userId,
            'start_time'      => date('Y-m-d H:i:s'),
            'cash_start'      => $cashStart,
            'cash_end_system' => 0.00,
            'cash_end_actual' => 0.00,
            'status'          => 'open'
        ];

        $cashShiftModel->insert($shiftData);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Shift kasir berhasil dibuka.',
            'data'    => $shiftData
        ]);
    }

    public function closeShift()
    {
        $rules = [
            'shift_id'        => 'required',
            'cash_end_actual' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Input tidak valid.',
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $auth = $this->getAuthCredentials();
        if (!$auth) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi tidak valid atau kadaluwarsa.'
            ]);
        }

        $tenantId = $auth['tenant_id'];
        $shiftId = $this->request->getVar('shift_id');
        $cashEndActual = (float)$this->request->getVar('cash_end_actual');

        $cashShiftModel = new CashShiftModel();
        $shift = $cashShiftModel->where('tenant_id', $tenantId)->find($shiftId);

        if (!$shift || $shift['status'] !== 'open') {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Shift kasir tidak aktif atau tidak ditemukan.'
            ]);
        }

        $expectedTotal = (float)$shift['cash_start'] + (float)$shift['cash_end_system'];
        $discrepancy = $cashEndActual - $expectedTotal;

        $updateData = [
            'end_time'        => date('Y-m-d H:i:s'),
            'cash_end_actual' => $cashEndActual,
            'status'          => 'closed'
        ];

        $cashShiftModel->update($shiftId, $updateData);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Shift kasir berhasil ditutup.',
            'data'    => array_merge($shift, $updateData, [
                'expected_cash' => $expectedTotal,
                'discrepancy'   => $discrepancy
            ])
        ]);
    }

    public function checkout()
    {
        $rules = [
            'shift_id'       => 'required',
            'outlet_id'      => 'required',
            'items'          => 'required',
            'payment_method' => 'required|in_list[cash,qris,debit,credit,transfer]',
            'amount_paid'    => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Input tidak valid.',
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $auth = $this->getAuthCredentials();
        if (!$auth) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi tidak valid atau kadaluwarsa.'
            ]);
        }

        $tenantId = $auth['tenant_id'];
        $outletId = $this->request->getVar('outlet_id');
        $shiftId = $this->request->getVar('shift_id');

        // Fetch tax and service charge percentages from outlet config
        $outletModel = new OutletModel();
        $outlet = $outletModel->where('tenant_id', $tenantId)->find($outletId);

        if (!$outlet) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Outlet tidak ditemukan.'
            ]);
        }

        // Validate shift is open and belongs to this outlet
        $cashShiftModel = new CashShiftModel();
        $shift = $cashShiftModel->where('tenant_id', $tenantId)
                                ->where('outlet_id', $outletId)
                                ->find($shiftId);

        if (!$shift || $shift['status'] !== 'open') {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Shift kasir tidak aktif atau tidak valid.'
            ]);
        }

        $itemsInput = $this->request->getVar('items');
        if (is_string($itemsInput)) {
            $itemsInput = json_decode($itemsInput, true) ?? [];
        }

        $checkoutData = [
            'tenant_id'                 => $tenantId,
            'outlet_id'                 => $outletId,
            'shift_id'                  => $shiftId,
            'customer_id'               => $this->request->getVar('customer_id'),
            'items'                     => $itemsInput,
            'payment_method'            => $this->request->getVar('payment_method'),
            'amount_paid'               => $this->request->getVar('amount_paid'),
            'discount'                  => $this->request->getVar('discount') ?? 0.00,
            'tax_percentage'            => $outlet['tax_percentage'],
            'service_charge_percentage' => $outlet['service_charge_percentage']
        ];

        try {
            $transactionService = new TransactionService();
            $result = $transactionService->processCheckout($checkoutData);

            // Update shift system cash based on cash payment or split payment cash portion
            $cashPortion = (float)($this->request->getVar('cash_portion') ?? 0.00);
            if ($checkoutData['payment_method'] === 'cash') {
                $newSystemCash = (float)$shift['cash_end_system'] + (float)$result['grand_total'];
                $cashShiftModel->update($shiftId, [
                    'cash_end_system' => $newSystemCash
                ]);
            } elseif ($cashPortion > 0) {
                $newSystemCash = (float)$shift['cash_end_system'] + $cashPortion;
                $cashShiftModel->update($shiftId, [
                    'cash_end_system' => $newSystemCash
                ]);
            }

            return $this->response->setJSON($result);

        } catch (Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
