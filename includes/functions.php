<?php
/**
 * Core Application Bootstrap & Reusable Helpers
 * NK Designs E-Commerce Platform (Phase 3)
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/security.php';

nk_start_session();
nk_send_security_headers();

/**
 * Build an application-relative URL respecting BASE_PATH.
 */
function nk_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    $prefix = BASE_PATH;
    return $clean === '' ? ($prefix !== '' ? $prefix . '/' : '/') : $prefix . '/' . $clean;
}

/**
 * Build an asset URL under /assets.
 */
function nk_asset(string $path): string
{
    return nk_url('assets/' . ltrim($path, '/'));
}

/**
 * Format an amount in Zambian Kwacha (e.g. "K 11,400").
 */
function nk_price(float|int|string $amount, int $decimals = 0): string
{
    $numeric = is_numeric($amount) ? (float) $amount : 0.0;
    return CURRENCY_SYMBOL . ' ' . number_format($numeric, $decimals, '.', ',');
}

/**
 * Build a WhatsApp click-to-chat URL with pre-filled message.
 */
function nk_whatsapp_url(string $message): string
{
    $digits = preg_replace('/\D+/', '', WHATSAPP_NUMBER) ?? '';
    $base = $digits !== '' ? 'https://wa.me/' . $digits : 'https://wa.me/';
    return $base . '?text=' . rawurlencode($message);
}

/**
 * Return current session cart item count (defaults to 0 when empty).
 */
function nk_cart_count(): int
{
    if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }

    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        if (is_array($item) && isset($item['qty'])) {
            $count += max(0, (int) $item['qty']);
        }
    }
    return $count;
}

/**
 * Fetch a site setting from MySQL site_settings table if available, falling back to default.
 */
function nk_setting(string $key, string $default = ''): string
{
    static $cache = null;

    if ($cache === null) {
        $cache = [];
        $db = nk_db_try();
        if ($db !== null) {
            try {
                $res = $db->query('SELECT setting_key, setting_value FROM site_settings');
                if ($res instanceof mysqli_result) {
                    while ($row = $res->fetch_assoc()) {
                        $cache[(string) $row['setting_key']] = (string) ($row['setting_value'] ?? '');
                    }
                    $res->free();
                }
            } catch (Throwable $e) {
                error_log('[NK Designs Settings] Could not read site_settings: ' . $e->getMessage());
            }
        }
    }

    $val = $cache[$key] ?? '';
    return $val !== '' ? $val : $default;
}

/**
 * Flash message helper for PRG (Post/Redirect/Get) flows.
 */
function nk_set_flash(string $type, string $message): void
{
    $_SESSION['_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

/**
 * Retrieve and clear any pending flash message.
 *
 * @return array{type: string, message: string}|null
 */
function nk_get_flash(): ?array
{
    if (empty($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
        return null;
    }

    $flash = $_SESSION['_flash'];
    unset($_SESSION['_flash']);
    return [
        'type' => (string) ($flash['type'] ?? 'info'),
        'message' => (string) ($flash['message'] ?? ''),
    ];
}
