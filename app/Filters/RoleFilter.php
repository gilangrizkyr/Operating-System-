<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (empty($arguments)) {
            return;
        }

        $session = session();
        $isApi = strpos($request->getUri()->getPath(), 'api/') !== false;

        $userRole = null;

        if ($isApi) {
            // Get from decoded token attached in JWTAuthFilter
            $decodedToken = $request->decodedToken ?? null;
            if ($decodedToken) {
                $userRole = $decodedToken['role'] ?? null;
            }
        } else {
            // Get from session
            $userRole = $session->get('role');
        }

        if (!$userRole || !in_array($userRole, $arguments, true)) {
            if ($isApi) {
                return Services::response()
                    ->setStatusCode(403)
                    ->setJSON([
                        'success' => false,
                        'message' => 'Anda tidak memiliki hak akses untuk fungsi ini.'
                    ]);
            } else {
                return Services::response()
                    ->setStatusCode(403)
                    ->setBody(view('errors/html/error_403', [
                        'message' => 'Anda tidak memiliki hak akses untuk mengakses halaman ini.'
                    ]));
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
