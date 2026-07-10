<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\TenantModel;
use App\Models\OutletModel;
use Exception;

class Auth extends BaseController
{
    public function showLogin()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $rules = [
            'login'    => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Silakan masukkan username/email dan kata sandi yang valid.');
            return redirect()->back()->withInput();
        }

        $loginInput = $this->request->getVar('login');
        $password = $this->request->getVar('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $loginInput)
                          ->orWhere('email', $loginInput)
                          ->first();

        if (!$user) {
            session()->setFlashdata('error', 'Username/Email atau kata sandi salah.');
            return redirect()->back()->withInput();
        }

        if (!password_verify($password, $user['password_hash'])) {
            session()->setFlashdata('error', 'Username/Email atau kata sandi salah.');
            return redirect()->back()->withInput();
        }

        if (!$user['is_active']) {
            session()->setFlashdata('error', 'Akun Anda dinonaktifkan. Silakan hubungi pemilik bisnis.');
            return redirect()->back()->withInput();
        }

        $tenantModel = new TenantModel();
        $tenant = $tenantModel->find($user['tenant_id']);

        if (!$tenant) {
            session()->setFlashdata('error', 'Informasi bisnis/tenant tidak ditemukan.');
            return redirect()->back()->withInput();
        }

        if (in_array($tenant['subscription_status'], ['expired', 'suspended'], true)) {
            session()->setFlashdata('error', 'Masa langganan bisnis Anda telah berakhir atau ditangguhkan.');
            return redirect()->back()->withInput();
        }

        // Set Session data
        session()->set([
            'isLoggedIn'    => true,
            'user_id'       => $user['id'],
            'tenant_id'     => $user['tenant_id'],
            'role'          => $user['role'],
            'full_name'     => $user['full_name'],
            'business_name' => $tenant['business_name']
        ]);

        // Update last login
        $userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s')
        ]);

        session()->setFlashdata('success', 'Selamat datang kembali di Usahain!');
        return redirect()->to('/dashboard');
    }

    public function showRegister()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    public function register()
    {
        $rules = [
            'business_name' => 'required|min_length[3]|max_length[100]',
            'business_type' => 'required',
            'owner_name'    => 'required|min_length[3]|max_length[100]',
            'owner_phone'   => 'required|min_length[8]|max_length[20]|is_unique[tenants.owner_phone]',
            'username'      => 'required|min_length[3]|max_length[50]',
            'email'         => 'required|valid_email',
            'password'      => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->back()->withInput();
        }

        // Check user uniqueness inside this app context (globally unique username/email for login)
        $userModel = new UserModel();
        $existingUser = $userModel->where('username', $this->request->getVar('username'))
                                  ->orWhere('email', $this->request->getVar('email'))
                                  ->first();

        if ($existingUser) {
            session()->setFlashdata('errors', ['Akun dengan username atau email ini sudah terdaftar.']);
            return redirect()->back()->withInput();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $tenantId = 'tenant-' . uniqid();
            
            // 1. Create Tenant
            $tenantModel = new TenantModel();
            $tenantModel->insert([
                'id'                  => $tenantId,
                'business_name'       => $this->request->getVar('business_name'),
                'business_type'       => $this->request->getVar('business_type'),
                'owner_name'          => $this->request->getVar('owner_name'),
                'owner_phone'         => $this->request->getVar('owner_phone'),
                'subscription_status' => 'trial',
                'subscription_until'  => date('Y-m-d H:i:s', strtotime('+30 days')),
            ]);

            // 2. Create User Owner
            $userId = 'user-' . uniqid();
            $userModel->insert([
                'id'            => $userId,
                'tenant_id'     => $tenantId,
                'username'      => $this->request->getVar('username'),
                'email'         => $this->request->getVar('email'),
                'password_hash' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
                'full_name'     => $this->request->getVar('owner_name'),
                'phone'         => $this->request->getVar('owner_phone'),
                'role'          => 'owner',
                'is_active'     => 1,
            ]);

            // 3. Create Default Outlet
            $outletModel = new OutletModel();
            $outletModel->insert([
                'id'                        => 'outlet-' . uniqid(),
                'tenant_id'                 => $tenantId,
                'name'                      => 'Outlet Utama - ' . $this->request->getVar('business_name'),
                'address'                   => 'Alamat Outlet Belum Diatur',
                'phone'                     => $this->request->getVar('owner_phone'),
                'tax_percentage'            => 10.00,
                'service_charge_percentage' => 0.00,
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new Exception("Pendaftaran gagal karena masalah database.");
            }

            session()->setFlashdata('success', 'Pendaftaran bisnis berhasil! Silakan masuk menggunakan akun Owner Anda.');
            return redirect()->to('/login');

        } catch (Exception $e) {
            $db->transRollback();
            session()->setFlashdata('errors', [$e->getMessage()]);
            return redirect()->back()->withInput();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
