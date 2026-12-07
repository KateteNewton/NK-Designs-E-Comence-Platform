<?php
/**
 * MySQLi Database Connection & Prepared Statement Helpers
 * NK Designs E-Commerce Platform (Phase 3)
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * Return a shared MySQLi database connection.
 *
 * @throws mysqli_sql_exception When MySQL cannot be reached or database is missing.
 */
function nk_db(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $mysqli = mysqli_init();
    if ($mysqli === false) {
        throw new RuntimeException('Failed to initialise MySQLi handle.');
    }

    $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    $mysqli->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    $mysqli->set_charset(DB_CHARSET);

    $connection = $mysqli;
    return $connection;
}

/**
 * Attempt to obtain a MySQLi connection without throwing an uncaught exception.
 */
function nk_db_try(): ?mysqli
{
    try {
        return nk_db();
    } catch (Throwable $e) {
        error_log('[NK Designs DB] Connection failed: ' . $e->getMessage());
        return null;
    }
}

/**
 * Report current database connectivity status for diagnostics / health checks.
 *
 * @return array{connected: bool, server_info: ?string, database: string, error: ?string}
 */
function nk_db_status(): array
{
    try {
        $db = nk_db();
        return [
            'connected' => true,
            'server_info' => $db->server_info,
            'database' => DB_NAME,
            'error' => null,
        ];
    } catch (Throwable $e) {
        error_log('[NK Designs DB] Status check failed: ' . $e->getMessage());
        return [
            'connected' => false,
            'server_info' => null,
            'database' => DB_NAME,
            'error' => APP_DEBUG ? $e->getMessage() : 'Database connection unavailable.',
        ];
    }
}

/**
 * Execute a parameterised SQL query using MySQLi prepared statements.
 *
 * @param string $sql    SQL statement with ? placeholders
 * @param string $types  MySQLi bind_param type string (e.g. 'ssi')
 * @param array  $params Values to bind
 */
function nk_db_query(string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $db = nk_db();
    $stmt = $db->prepare($sql);

    if ($types !== '' && $params !== []) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    return $stmt;
}
