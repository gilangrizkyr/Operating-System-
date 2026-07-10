<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AuditLogModel;
use Exception;

class Users extends BaseController
{
    private function getTenantId()
    {
        return session()->get('tenant_id');
    }

    private function getUserId()
    {
        return session()->get('user_id');
    }

    private function getUserRole()
    {
        return session()->get('role');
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

        // Only Owner can manage employees
        if ($this->getUserRole() !== 'owner') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Hanya Owner yang dapat mengelola karyawan.');
        }

        $userModel = new UserModel();
        $users = $userModel->where('tenant_id', $tenantId)->findAll();

        $roles = [
            'owner'     => 'Owner / Pemilik',
            'manager'   => 'Manager Cabang',
            'kasir'     => 'Kasir',
            'gudang'    => 'Staff Gudang',
            'finance'   => 'Finance / Akuntan',
            'marketing' => 'Marketing',
            'hrd'       => 'HRD'
        ];

        $data = [
            'title' => 'Manajemen Karyawan & Hak Akses',
            'users' => $users,
            'roles' => $roles
        ];

        return view('users/index', $data);
    }

    public function saveUser()
    {
        if ($this->getUserRole() !== 'owner') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $tenantId = $this->getTenantId();
        $id = $this->request->getVar('id');

        $rules = [
            'username'  => 'required|alpha_numeric|min_length[3]',
            'email'     => 'required|valid_email',
            'full_name' => 'required|min_length[3]',
            'role'      => 'required|in_list[owner,manager,kasir,gudang,finance,marketing,hrd]',
        ];

        if (empty($id)) {
            $rules['password'] = 'required|min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input data karyawan tidak valid.');
        }

        $userModel = new UserModel();
        $data = [
            'tenant_id' => $tenantId,
            'username'  => strtolower($this->request->getVar('username')),
            'email'     => strtolower($this->request->getVar('email')),
            'full_name' => $this->request->getVar('full_name'),
            'phone'     => $this->request->getVar('phone'),
            'role'      => $this->request->getVar('role'),
            'is_active' => (int)($this->request->getVar('is_active') ?? 1)
        ];

        // Check unique username & email for this tenant (excluding current user ID if edit)
        $existingUser = $userModel->where('tenant_id', $tenantId)
                                  ->groupStart()
                                    ->where('username', $data['username'])
                                    ->orWhere('email', $data['email'])
                                  ->groupEnd();
        if (!empty($id)) {
            $existingUser->where('id !=', $id);
        }
        if ($existingUser->first()) {
            return redirect()->back()->withInput()->with('error', 'Username atau Email sudah terdaftar di sistem.');
        }

        $password = $this->request->getVar('password');
        if (!empty($password)) {
            $data['password_hash'] = password_hash($password, PASSWORD_ARGON2ID);
        }

        try {
            if (!empty($id)) {
                $userModel->update($id, $data);
                $this->logAction('update_user', 'users', "Memperbarui data karyawan: {$data['full_name']} ({$data['role']})");
                return redirect()->to('/users')->with('success', 'Data karyawan berhasil diperbarui.');
            } else {
                $data['id'] = 'user-' . uniqid();
                $userModel->insert($data);
                $this->logAction('create_user', 'users', "Menambahkan karyawan baru: {$data['full_name']} ({$data['role']})");
                return redirect()->to('/users')->with('success', 'Karyawan baru berhasil ditambahkan.');
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data karyawan: ' . $e->getMessage());
        }
    }

    public function deleteUser($id)
    {
        if ($this->getUserRole() !== 'owner') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        // Prevent self deletion
        if ($id === $this->getUserId()) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $tenantId = $this->getTenantId();
        $userModel = new UserModel();
        $employee = $userModel->where('tenant_id', $tenantId)->find($id);

        if (!$employee) {
            return redirect()->to('/users')->with('error', 'Karyawan tidak ditemukan.');
        }

        try {
            $userModel->delete($id);
            $this->logAction('delete_user', 'users', "Menghapus karyawan: {$employee['full_name']}");
            return redirect()->to('/users')->with('success', 'Karyawan berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->to('/users')->with('error', 'Gagal menghapus karyawan: ' . $e->getMessage());
        }
    }
}
