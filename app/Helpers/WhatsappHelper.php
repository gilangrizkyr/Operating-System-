<?php

namespace App\Helpers;

class WhatsappHelper
{
    /**
     * Simulates sending a WhatsApp notification.
     * Logs the payload to writable/logs/whatsapp.log for audit purposes.
     */
    public static function send(string $tenantId, string $phone, string $message): bool
    {
        $logPath = WRITEPATH . 'logs/whatsapp.log';
        
        $logDir = dirname($logPath);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] Tenant ID: {$tenantId} | To: {$phone} |\nMessage:\n{$message}\n" . str_repeat('-', 50) . "\n";

        // Append to file
        return file_put_contents($logPath, $logEntry, FILE_APPEND) !== false;
    }
}
