<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\TenantModel;
use App\Libraries\JWTAuth;

class AuthController extends BaseController
{
    public function login()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'login'    => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Input tidak valid.',
                'errors'  => $validation->getErrors()
            ]);
        }

        $loginInput = $this->request->getVar('login');
        $password = $this->request->getVar('password');

        $userModel = new UserModel();
        // Check either username or email
        $user = $userModel->where('username', $loginInput)
                          ->orWhere('email', $loginInput)
                          ->first();

        if (!$user) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Username/Email atau password salah.'
            ]);
        }

        if (!password_verify($password, $user['password_hash'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Username/Email atau password salah.'
            ]);
        }

        if (!$user['is_active']) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Akun Anda dinonaktifkan. Silakan hubungi pemilik bisnis.'
            ]);
        }

        // Get tenant information
        $tenantModel = new TenantModel();
        $tenant = $tenantModel->find($user['tenant_id']);

        if (!$tenant) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Informasi bisnis/tenant tidak ditemukan.'
            ]);
        }

        if (in_array($tenant['subscription_status'], ['expired', 'suspended'], true)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Masa langganan bisnis Anda telah berakhir atau ditangguhkan.'
            ]);
        }

        // Generate JWT Token
        $token = JWTAuth::generateToken($user['id'], $user['tenant_id'], $user['role']);

        // Update last login
        $userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'user' => [
                    'id'        => $user['id'],
                    'username'  => $user['username'],
                    'email'     => $user['email'],
                    'full_name' => $user['full_name'],
                    'role'      => $user['role']
                ],
                'tenant' => [
                    'id'            => $tenant['id'],
                    'business_name' => $tenant['business_name'],
                    'business_type' => $tenant['business_type']
                ]
            ]
        ]);
    }
}
