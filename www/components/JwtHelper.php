<?php

namespace app\components;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Yii;

class JwtHelper
{
    private static $secret = 'your-very-secret-jwt-key-change-this-in-production';
    private static $algorithm = 'HS256';

    public static function generateToken($userId, $username)
    {
        $issuedAt = time();
        $expire = $issuedAt + 3600 * 24 * 7;

        $payload = [
            'iss' => 'yii2-rest-api',
            'iat' => $issuedAt,
            'exp' => $expire,
            'userId' => $userId,
            'username' => $username,
        ];

        return JWT::encode($payload, self::$secret, self::$algorithm);
    }

    public static function validateToken($token)
    {
        try {
            $decoded = JWT::decode($token, new Key(self::$secret, self::$algorithm));
            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function getUserIdFromToken($token)
    {
        $decoded = self::validateToken($token);
        return $decoded ? $decoded['userId'] : null;
    }
}