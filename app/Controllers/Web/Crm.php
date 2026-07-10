<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\CustomerModel;
use App\Models\AuditLogModel;
use Exception;

class Crm extends BaseController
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

        $customerModel = new CustomerModel();
        $customers = $customerModel->where('tenant_id', $tenantId)
                                   ->orderBy('name', 'ASC')
                                   ->findAll();

        // Calculate Stats
        $totalCustomers = count($customers);
        $totalPoints = 0;
        $topCustomer = '-';
        $maxPoints = -1;

        foreach ($customers as $c) {
            $totalPoints += (int)$c['points'];
            if ((int)$c['points'] > $maxPoints) {
                $maxPoints = (int)$c['points'];
                $topCustomer = $c['name'] . " (" . $c['points'] . " Poin)";
            }
        }

        $avgPoints = $totalCustomers > 0 ? round($totalPoints / $totalCustomers, 1) : 0;

        $data = [
            'title'          => 'Manajemen Pelanggan & CRM',
            'customers'      => $customers,
            'totalCustomers' => $totalCustomers,
            'avgPoints'      => $avgPoints,
            'topCustomer'    => $totalCustomers > 0 ? $topCustomer : '-'
        ];

        return view('crm/index', $data);
    }

    public function saveCustomer()
    {
        $tenantId = $this->getTenantId();
        $id = $this->request->getVar('id');

        $rules = [
            'name'  => 'required|min_length[2]',
            'phone' => 'required|min_length[7]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input data pelanggan tidak valid.');
        }

        $customerModel = new CustomerModel();
        $data = [
            'tenant_id' => $tenantId,
            'name'      => $this->request->getVar('name'),
            'phone'     => $this->request->getVar('phone'),
            'email'     => $this->request->getVar('email') ?: null,
            'points'    => (int)($this->request->getVar('points') ?? 0)
        ];

        try {
            if (!empty($id)) {
                $customerModel->update($id, $data);
                $this->logAction('update_customer', 'crm', "Memperbarui pelanggan: {$data['name']} ({$data['phone']})");
                return redirect()->to('/crm')->with('success', 'Profil pelanggan berhasil diperbarui.');
            } else {
                $data['id'] = 'cust-' . uniqid();
                $customerModel->insert($data);
                $this->logAction('create_customer', 'crm', "Mendaftarkan pelanggan baru: {$data['name']} ({$data['phone']})");
                return redirect()->to('/crm')->with('success', 'Pelanggan baru berhasil didaftarkan.');
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data pelanggan: ' . $e->getMessage());
        }
    }

    public function deleteCustomer($id)
    {
        $tenantId = $this->getTenantId();
        $customerModel = new CustomerModel();
        $customer = $customerModel->where('tenant_id', $tenantId)->find($id);

        if (!$customer) {
            return redirect()->to('/crm')->with('error', 'Pelanggan tidak ditemukan.');
        }

        try {
            $customerModel->delete($id);
            $this->logAction('delete_customer', 'crm', "Menghapus pelanggan: {$customer['name']}");
            return redirect()->to('/crm')->with('success', 'Pelanggan berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/crm')->with('error', 'Gagal menghapus pelanggan: ' . $e->getMessage());
        }
    }

    public function addPoints()
    {
        $id = $this->request->getVar('id');
        $addPoints = (int)$this->request->getVar('points_to_add');

        if (empty($id) || $addPoints === 0) {
            return redirect()->to('/crm')->with('error', 'Parameter penyesuaian poin tidak valid.');
        }

        $customerModel = new CustomerModel();
        $customer = $customerModel->where('tenant_id', $this->getTenantId())->find($id);

        if (!$customer) {
            return redirect()->to('/crm')->with('error', 'Pelanggan tidak ditemukan.');
        }

        try {
            $newPoints = max(0, (int)$customer['points'] + $addPoints);
            $customerModel->update($id, ['points' => $newPoints]);
            $this->logAction('adjust_points', 'crm', "Menyesuaikan poin pelanggan: {$customer['name']} ({$customer['points']} -> {$newPoints})");
            return redirect()->to('/crm')->with('success', "Poin pelanggan {$customer['name']} berhasil disesuaikan.");
        } catch (Exception $e) {
            return redirect()->to('/crm')->with('error', 'Gagal menyesuaikan poin: ' . $e->getMessage());
        }
    }

    public function getHistory($id)
    {
        $tenantId = $this->getTenantId();
        $customerModel = new CustomerModel();
        $customer = $customerModel->where('tenant_id', $tenantId)->find($id);

        if (!$customer) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.'
            ]);
        }

        $db = \Config\Database::connect();
        $transactions = $db->table('transactions')
                           ->select('transactions.*, outlets.name as outlet_name')
                           ->join('outlets', 'outlets.id = transactions.outlet_id', 'left')
                           ->where('transactions.tenant_id', $tenantId)
                           ->where('transactions.customer_id', $id)
                           ->orderBy('transactions.created_at', 'DESC')
                           ->get()
                           ->getResultArray();

        return $this->response->setJSON([
            'success'      => true,
            'customer'     => $customer,
            'transactions' => $transactions
        ]);
    }

    public function campaign()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $customerModel = new CustomerModel();
        $customers = $customerModel->where('tenant_id', $tenantId)
                                   ->orderBy('name', 'ASC')
                                   ->findAll();

        $data = [
            'title'     => 'WA Campaign (AI Marketing)',
            'customers' => $customers
        ];

        return view('crm/campaign', $data);
    }

    public function generateCampaign()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi Anda telah berakhir.'
            ]);
        }

        $segment = $this->request->getVar('segment') ?: 'all';
        $aiService = new \App\Domain\AI\Services\AiCoPilotService();
        $response = $aiService->processMessage($tenantId, "promo");

        // Clean markdown backticks for text editor if any
        $rawReply = $response['reply'] ?? '';
        $text = '';
        if (preg_match('/```text\n(.*?)\n```/s', $rawReply, $matches)) {
            $text = $matches[1];
        } else {
            $text = $rawReply;
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => $text
        ]);
    }

    public function sendCampaign()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $message = $this->request->getVar('message');
        $customerIds = $this->request->getVar('customers');

        if (empty($message)) {
            return redirect()->back()->with('error', 'Pesan broadcast tidak boleh kosong.');
        }

        if (empty($customerIds) || !is_array($customerIds)) {
            return redirect()->back()->with('error', 'Silakan pilih minimal satu pelanggan tujuan.');
        }

        $customerModel = new CustomerModel();
        $sentCount = 0;

        foreach ($customerIds as $id) {
            $customer = $customerModel->where('tenant_id', $tenantId)->find($id);
            if ($customer) {
                \App\Helpers\WhatsappHelper::send($tenantId, $customer['phone'], $message);
                $sentCount++;
            }
        }

        $this->logAction('send_campaign', 'crm', "Mengirim broadcast WhatsApp Campaign ke {$sentCount} pelanggan.");

        return redirect()->to('/crm/campaign')->with('success', "Kampanye berhasil disiarkan ke {$sentCount} pelanggan secara simulasi! Silakan cek writable/logs/whatsapp.log");
    }
}
