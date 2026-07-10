<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\AuditLogModel;

class AuditLogs extends BaseController
{
    private function getTenantId()
    {
        return session()->get('tenant_id');
    }

    private function getUserRole()
    {
        return session()->get('role');
    }

    public function index()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        // Restrict to owner
        if ($this->getUserRole() !== 'owner') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Hanya Owner yang dapat melihat audit log sistem.');
        }

        $auditLogModel = new AuditLogModel();
        $logs = $auditLogModel->select('audit_logs.*, users.full_name as user_name')
                             ->join('users', 'users.id = audit_logs.user_id', 'left')
                             ->where('audit_logs.tenant_id', $tenantId)
                             ->orderBy('audit_logs.created_at', 'DESC')
                             ->findAll(100); // Limit to top 100 entries

        $data = [
            'title' => 'Jejak Aktivitas & Log Audit Keamanan',
            'logs'  => $logs
        ];

        return view('audit_logs/index', $data);
    }
}
