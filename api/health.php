<?php
/**
 * Phase 3 Environment & MySQLi Connectivity Health Check
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$dbStatus = nk_db_status();

echo json_encode([
    'status' => $dbStatus['connected'] ? 'ok' : 'degraded',
    'app' => APP_NAME,
    'environment' => APP_ENV,
    'php_version' => PHP_VERSION,
    'mysqli_loaded' => extension_loaded('mysqli'),
    'session_active' => session_status() === PHP_SESSION_ACTIVE,
    'currency' => CURRENCY_CODE,
    'database' => [
        'name' => $dbStatus['database'],
        'connected' => $dbStatus['connected'],
        'server_info' => $dbStatus['server_info'],
        'error' => $dbStatus['error'],
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
