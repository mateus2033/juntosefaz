<?php

require_once __DIR__ . '/vendor/autoload.php';

if (file_exists(__DIR__ . '/.env')) {
    Dotenv\Dotenv::createImmutable(__DIR__)->safeLoad();
}

$env = fn (string $key, string $default) => getenv($key) ?: ($_ENV[$key] ?? $default);

return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/database/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'mysql',
            'host' => $env('DB_HOST', 'db'),
            'name' => $env('DB_DATABASE', 'app_database'),
            'user' => $env('DB_USERNAME', 'app_user'),
            'pass' => $env('DB_PASSWORD', '123456'),
            'port' => $env('DB_PORT', '3306'),
            'charset' => 'utf8mb4',
        ],
    ],
    'version_order' => 'creation',
];
