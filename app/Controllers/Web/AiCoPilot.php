<?php

namespace App\Controllers\Web;

use App\Controllers\BaseController;
use App\Domain\AI\Services\AiCoPilotService;
use CodeIgniter\API\ResponseTrait;

class AiCoPilot extends BaseController
{
    use ResponseTrait;

    private function getTenantId()
    {
        return session()->get('tenant_id');
    }

    public function index()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $data = [
            'title' => 'AI Business Co-Pilot'
        ];

        return view('ai_copilot/index', $data);
    }

    public function chat()
    {
        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return $this->failUnauthorized('Session expired.');
        }

        $message = $this->request->getVar('message') ?: '';
        if (empty($message)) {
            return $this->fail('Message cannot be empty.');
        }

        $aiService = new AiCoPilotService();
        $response = $aiService->processMessage($tenantId, $message);

        return $this->respond($response);
    }
}
