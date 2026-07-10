<?php

namespace App\Libraries;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JWTAuth
{
    private static function getSecretKey(): string
    {
        // Fallback secret if not configured in .env
        return env('JWT_SECRET') ?? 'UsahainDefaultSecureSecretKeyForJWTAuth2026';
    }

    public static function generateToken(string $userId, string $tenantId, string $role): string
    {
        $issuedAt = time();
        $expirationTime = $issuedAt + (60 * 60 * 24); // Token valid for 24 hours
        $payload = [
            'iss' => 'usahain.com',
            'aud' => 'usahain-app',
            'iat' => $issuedAt,
            'exp' => $expirationTime,
            'sub' => $userId,
            'tenant_id' => $tenantId,
            'role'      => $role
        ];

        return JWT::encode($payload, self::getSecretKey(), 'HS256');
    }

    public static function validateToken(string $token)
    {
        try {
            $decoded = JWT::decode($token, new Key(self::getSecretKey(), 'HS256'));
            return (array) $decoded;
        } catch (Exception $e) {
            return null;
        }
    }
}
