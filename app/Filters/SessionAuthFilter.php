<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SessionAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->has('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $tenantId = $session->get('tenant_id');
        $tenantModel = new \App\Models\TenantModel();
        $tenant = $tenantModel->find($tenantId);

        if ($tenant) {
            $now = date('Y-m-d H:i:s');
            $isExpired = false;

            if ($tenant['subscription_until'] < $now) {
                $isExpired = true;
                if ($tenant['subscription_status'] !== 'expired') {
                    $tenantModel->update($tenantId, ['subscription_status' => 'expired']);
                    $tenant['subscription_status'] = 'expired';
                }
            }

            if ($tenant['subscription_status'] === 'expired' || $tenant['subscription_status'] === 'suspended') {
                // Get the current path relative to the site URL
                $uri = $request->getUri();
                $path = $uri->getPath();

                // Clean leading slash if any
                $path = ltrim($path, '/');

                // Allow access to 'billing', 'billing/upgrade', and 'logout'
                if ($path !== 'billing' && $path !== 'billing/upgrade' && $path !== 'logout') {
                    if ($session->get('role') === 'owner') {
                        return redirect()->to('/billing')->with('error', 'Masa langganan bisnis Anda telah berakhir. Silakan lakukan perpanjangan atau upgrade paket.');
                    } else {
                        // Kick out non-owners
                        session()->destroy();
                        return redirect()->to('/login')->with('error', 'Masa langganan bisnis Anda telah berakhir. Silakan hubungi pemilik bisnis Anda.');
                    }
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
