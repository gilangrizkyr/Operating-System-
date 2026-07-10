<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\TenantModel;
use App\Models\OutletModel;
use App\Models\ExpenseModel;
use App\Models\AuditLogModel;
use Exception;

class Billing extends BaseController
{
    private function getTenantId()
    {
        return session()->get('tenant_id');
    }

    private function getUserId()
    {
        return session()->get('user_id');
    }

    private function logAction(string $action, string $module, string $description)
    {
        $auditLogModel = new AuditLogModel();
        $auditLogModel->insert([
            'tenant_id'   => $this->getTenantId(),
            'user_id'     => $this->getUserId(),
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => $this->request->getIPAddress(),
            'user_agent'  => $this->request->getUserAgent()->getAgentString()
        ]);
    }

    public function index()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $tenantModel = new TenantModel();
        $tenant = $tenantModel->find($tenantId);

        if (!$tenant) {
            return redirect()->to('/logout');
        }

        // Calculate remaining days
        $now = time();
        $expiry = strtotime($tenant['subscription_until']);
        $diffSeconds = $expiry - $now;
        $remainingDays = max(0, ceil($diffSeconds / (60 * 60 * 24)));

        $data = [
            'title'         => 'Kelola Langganan & Billing',
            'tenant'        => $tenant,
            'remainingDays' => $remainingDays
        ];

        return view('billing/index', $data);
    }

    public function upgradePlan()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $rules = [
            'plan'     => 'required|in_list[starter,scale,enterprise]',
            'duration' => 'required|integer|in_list[1,6,12]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/billing')->with('error', 'Pilihan paket atau durasi tidak valid.');
        }

        $plan = $this->request->getVar('plan');
        $duration = (int)$this->request->getVar('duration');

        // Price configuration
        $prices = [
            'starter'    => 79000,
            'scale'      => 149000,
            'enterprise' => 249000
        ];
        
        $pricePerMonth = $prices[$plan];
        $totalAmount = $pricePerMonth * $duration;

        // Apply discount for 6 and 12 months
        if ($duration === 6) {
            $totalAmount = $totalAmount * 0.90; // 10% off
        } elseif ($duration === 12) {
            $totalAmount = $totalAmount * 0.80; // 20% off
        }

        $tenantModel = new TenantModel();
        $tenant = $tenantModel->find($tenantId);

        if (!$tenant) {
            return redirect()->to('/logout');
        }

        try {
            $currentStatus = $tenant['subscription_status'];
            $currentUntil = strtotime($tenant['subscription_until']);
            $now = time();

            // Calculate new expiry date
            if ($currentStatus === 'expired' || $currentUntil < $now) {
                // Expired or trial expired: extend from now
                $newExpiry = strtotime("+{$duration} months", $now);
            } else {
                // Active: extend from current expiry date
                $newExpiry = strtotime("+{$duration} months", $currentUntil);
            }

            $formattedNewExpiry = date('Y-m-d H:i:s', $newExpiry);

            // Update Tenant plan in database
            $tenantModel->update($tenantId, [
                'subscription_status' => 'active',
                'subscription_until'  => $formattedNewExpiry
            ]);

            // Log activity audit trail
            $this->logAction('upgrade_subscription', 'billing', "Upgrade langganan ke paket '" . ucfirst($plan) . "' selama {$duration} bulan. Berlaku s/d {$formattedNewExpiry}.");

            // Record as Expense for P&L transparency
            $outletModel = new OutletModel();
            $firstOutlet = $outletModel->where('tenant_id', $tenantId)->first();
            
            if ($firstOutlet) {
                $expenseModel = new ExpenseModel();
                $expenseModel->insert([
                    'id'          => 'exp-' . uniqid(),
                    'tenant_id'   => $tenantId,
                    'outlet_id'   => $firstOutlet['id'],
                    'category'    => 'Lain-lain',
                    'amount'      => $totalAmount,
                    'description' => "Biaya Langganan SaaS Usahain (Paket " . ucfirst($plan) . " - {$duration} Bulan)",
                    'date'        => date('Y-m-d')
                ]);
            }

            return redirect()->to('/billing')->with('success', "Pembayaran simulasi sukses! Paket '" . ucfirst($plan) . "' Anda aktif selama {$duration} bulan s/d " . date('d F Y', $newExpiry) . ".");

        } catch (Exception $e) {
            return redirect()->to('/billing')->with('error', 'Gagal memproses perpanjangan langganan: ' . $e->getMessage());
        }
    }
}
