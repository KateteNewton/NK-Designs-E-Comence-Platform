<?php
/**
 * Application Configuration & Environment Loader
 * NK Designs E-Commerce Platform (Phase 3)
 */

declare(strict_types=1);

if (!defined('NK_ROOT_PATH')) {
    define('NK_ROOT_PATH', dirname(__DIR__));
}

/**
 * Load key=value pairs from a .env file without overriding existing OS env vars.
 */
function nk_load_env(string $filePath): void
{
    if (!is_file($filePath) || !is_readable($filePath)) {
        return;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }

        $eqPos = strpos($trimmed, '=');
        if ($eqPos === false) {
            continue;
        }

        $key = trim(substr($trimmed, 0, $eqPos));
        $val = trim(substr($trimmed, $eqPos + 1));

        if ($key === '') {
            continue;
        }

        // Strip matching surrounding quotes
        $len = strlen($val);
        if (
            $len >= 2 &&
            (($val[0] === '"' && $val[$len - 1] === '"') ||
             ($val[0] === "'" && $val[$len - 1] === "'"))
        ) {
            $val = substr($val, 1, -1);
        }

        if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $val;
            putenv($key . '=' . $val);
        }
    }
}

nk_load_env(NK_ROOT_PATH . '/config/.env');
nk_load_env(NK_ROOT_PATH . '/.env');

/**
 * Retrieve an environment setting with optional default and boolean/int coercion.
 */
function nk_env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    $lower = strtolower((string) $value);
    return match ($lower) {
        'true', '(true)' => true,
        'false', '(false)' => false,
        'null', '(null)' => null,
        default => $value,
    };
}

// Application Environment & Error Handling
define('APP_NAME', (string) nk_env('APP_NAME', 'NK Designs'));
define('APP_TAGLINE', (string) nk_env('APP_TAGLINE', 'Technology. Hardware. Solutions.'));
define('APP_ENV', (string) nk_env('APP_ENV', 'local'));
define('APP_DEBUG', (bool) nk_env('APP_DEBUG', true));

date_default_timezone_set('Africa/Lusaka');

$logDir = NK_ROOT_PATH . '/storage/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}

ini_set('log_errors', '1');
ini_set('error_log', $logDir . '/php_errors.log');

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', '0');
}

// Database Constants
define('DB_HOST', (string) nk_env('DB_HOST', '127.0.0.1'));
define('DB_PORT', (int) nk_env('DB_PORT', 3306));
define('DB_NAME', (string) nk_env('DB_NAME', 'nk_designs'));
define('DB_USER', (string) nk_env('DB_USER', 'root'));
define('DB_PASS', (string) nk_env('DB_PASS', ''));
define('DB_CHARSET', (string) nk_env('DB_CHARSET', 'utf8mb4'));

// Storefront Constants
define('CURRENCY_CODE', (string) nk_env('CURRENCY_CODE', 'ZMW'));
define('CURRENCY_SYMBOL', (string) nk_env('CURRENCY_SYMBOL', 'K'));
define('WHATSAPP_NUMBER', (string) nk_env('WHATSAPP_NUMBER', ''));
define('BUSINESS_EMAIL', (string) nk_env('BUSINESS_EMAIL', ''));
define('BUSINESS_LOCATION', (string) nk_env('BUSINESS_LOCATION', 'Lusaka, Zambia'));

/**
 * Compute base URL path relative to web document root so links work on both
 * XAMPP (http://localhost/nk-designs/) and PHP built-in server (http://127.0.0.1:8000/).
 */
function nk_detect_base_path(): string
{
    $configuredUrl = (string) nk_env('APP_URL', '');
    if ($configuredUrl !== '') {
        $parsedPath = parse_url($configuredUrl, PHP_URL_PATH);
        if (is_string($parsedPath) && $parsedPath !== '') {
            return rtrim($parsedPath, '/');
        }
    }

    if (PHP_SAPI === 'cli' || empty($_SERVER['DOCUMENT_ROOT'])) {
        return '';
    }

    $docRoot = str_replace('\\', '/', (string) realpath((string) $_SERVER['DOCUMENT_ROOT']));
    $appRoot = str_replace('\\', '/', (string) realpath(NK_ROOT_PATH));

    if ($docRoot !== '' && $appRoot !== '' && str_starts_with(strtolower($appRoot), strtolower($docRoot))) {
        $relative = trim(substr($appRoot, strlen($docRoot)), '/');
        if ($relative === '') {
            return '';
        }
        $segments = array_map('rawurlencode', explode('/', $relative));
        return '/' . implode('/', $segments);
    }

    return '';
}

if (!defined('BASE_PATH')) {
    define('BASE_PATH', nk_detect_base_path());
}

/**
 * Configure and start a secure PHP session.
 */
function nk_start_session(): void
{
    if (PHP_SAPI === 'cli' || session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
    );

    session_name('NKDESIGNS_SESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => BASE_PATH !== '' ? BASE_PATH . '/' : '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_start();

    if (!isset($_SESSION['_created'])) {
        $_SESSION['_created'] = time();
    } elseif (time() - (int) $_SESSION['_created'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['_created'] = time();
    }
}

/**
 * Send baseline HTTP security headers for HTML responses.
 */
function nk_send_security_headers(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }

    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}
