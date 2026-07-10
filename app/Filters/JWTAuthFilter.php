<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\JWTAuth;
use Config\Services;

class JWTAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        
        if (empty($authHeader)) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => 'Token otentikasi tidak ditemukan.'
                ]);
        }

        // Expect: Bearer <token>
        $arr = explode(' ', $authHeader);
        $token = $arr[1] ?? '';

        $claims = JWTAuth::validateToken($token);

        if (!$claims) {
            return Services::response()
                ->setStatusCode(401)
                ->setJSON([
                    'success' => false,
                    'message' => 'Token otentikasi tidak valid atau telah kadaluwarsa.'
                ]);
        }

        // Validate subscription status
        $tenantId = $claims['tenant_id'] ?? null;
        if ($tenantId) {
            $tenantModel = new \App\Models\TenantModel();
            $tenant = $tenantModel->find($tenantId);
            if ($tenant) {
                $now = date('Y-m-d H:i:s');
                if ($tenant['subscription_until'] < $now || in_array($tenant['subscription_status'], ['expired', 'suspended'], true)) {
                    if ($tenant['subscription_status'] !== 'expired' && $tenant['subscription_until'] < $now) {
                        $tenantModel->update($tenantId, ['subscription_status' => 'expired']);
                    }
                    return Services::response()
                        ->setStatusCode(402)
                        ->setJSON([
                            'success' => false,
                            'message' => 'Masa langganan bisnis Anda telah berakhir. Transaksi POS tidak dapat diproses.'
                        ]);
                }
            }
        }

        // Attach decoded claims directly to the request object
        $request->decodedToken = $claims;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
