<?php
declare(strict_types=1);

$configFile = __DIR__ . '/../config/database.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('OpenForge is not configured yet. Copy config/database.php.example to config/database.php and enter your InfinityFree database credentials.');
}
$appConfig = require $configFile;
if (!is_array($appConfig)) {
    http_response_code(500);
    exit('Invalid OpenForge configuration.');
}

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('openforge_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

function db(): PDO
{
    global $appConfig;
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . $appConfig['host'] . ';dbname=' . $appConfig['database'] . ';charset=' . ($appConfig['charset'] ?? 'utf8mb4');
    $pdo = new PDO($dsn, $appConfig['username'], $appConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function app_config(string $key, mixed $default = null): mixed
{
    global $appConfig;
    return $appConfig[$key] ?? $default;
}

function is_installed(): bool
{
    try {
        $stmt = db()->query("SELECT setting_value FROM site_settings WHERE setting_key = 'installed' LIMIT 1");
        return $stmt->fetchColumn() === '1';
    } catch (Throwable) {
        return false;
    }
}

$currentFile = basename($_SERVER['SCRIPT_NAME'] ?? '');
if ($currentFile !== 'install.php' && !is_installed()) {
    header('Location: install.php');
    exit;
}
