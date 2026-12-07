<?php
/**
 * Security Helpers: Output Escaping, CSRF Protection, Input Validation
 * NK Designs E-Commerce Platform (Phase 3)
 */

declare(strict_types=1);

/**
 * HTML-escape output to prevent Cross-Site Scripting (XSS).
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or return the current session CSRF token.
 */
function nk_csrf_token(): string
{
    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Render a hidden HTML input carrying the session CSRF token.
 */
function nk_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(nk_csrf_token()) . '">';
}

/**
 * Verify a submitted CSRF token against the session token in constant time.
 */
function nk_verify_csrf(?string $submittedToken): bool
{
    if (empty($_SESSION['_csrf_token']) || !is_string($submittedToken) || $submittedToken === '') {
        return false;
    }

    return hash_equals($_SESSION['_csrf_token'], $submittedToken);
}

/**
 * Clean a single-line plain-text input string.
 */
function nk_clean_string(mixed $value, int $maxLength = 255): string
{
    $str = trim((string) $value);
    $str = preg_replace('/[\x00-\x1F\x7F]/u', '', $str) ?? '';
    if (mb_strlen($str, 'UTF-8') > $maxLength) {
        $str = mb_substr($str, 0, $maxLength, 'UTF-8');
    }
    return $str;
}
