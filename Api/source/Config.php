<?php

namespace Source;

use Fig\Http\Message\StatusCodeInterface as HttpResponse;

class Config
{
    public static function loadEnv(): void
    {
        $directory = dirname(__DIR__);

        if (file_exists($directory . '/.env')) {
            \Dotenv\Dotenv::createImmutable($directory)->safeLoad();
        }
    }

    public static function env(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);
        return $value !== false ? $value : ($_ENV[$key] ?? $default);
    }

    public static function jwt(): array
    {
        $secret = self::env('JWT_SECRET');

        if (!is_string($secret) || strlen($secret) < 32) {
            throw new \RuntimeException('JWT_SECRET is not configured (minimum of 32 characters).');
        }

        return ['secret' => $secret, 'ttl' => (int) self::env('JWT_TTL', 7200)];
    }

    public static function gateway(): array
    {
        $token = self::env('GATEWAY_TOKEN');
    
        if (!$token) {
            throw new \RuntimeException('GATEWAY_TOKEN is not configured.', HttpResponse::STATUS_INTERNAL_SERVER_ERROR);
        }
    
        return ['url' => self::env('GATEWAY_URL'), 'token' => $token];
    }

    public static function database(): array
    {
        return [
            'driver' => self::env('DB_CONNECTION'),
            'host' => self::env('DB_HOST'),
            'port' => (int) self::env('DB_PORT'),
            'database' => self::env('DB_DATABASE'),
            'username' => self::env('DB_USERNAME'),
            'password' => self::env('DB_PASSWORD'),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
        ];
    }
}
