<?php
/**
 * Paramount E-mart — Database Configuration
 * Change credentials to match your MySQL setup.
 */

define('DB_HOST',    getenv('DB_HOST')         ?: 'localhost');
define('DB_NAME',    getenv('DB_NAME')         ?: 'ldadotwp_paramountmart');
define('DB_USER',    getenv('DB_USER')         ?: 'ldadotwp_paramountmart');
define('DB_PASS',    getenv('DB_PASS')         ?: 'Paramount2026');
define('DB_CHARSET', 'utf8mb4');

define('ADMIN_TOKEN',   getenv('PES_ADMIN_TOKEN') ?: 'MrParamount');
define('ALLOWED_ORIGIN', getenv('STORE_URL')      ?: 'https://paramountmart.shop');
define('SITE_NAME',      'Paramount E-mart');
define('SITE_PHONE',     '+234 916 043 9848');
define('SITE_EMAIL',     'paramountdigitalservices@gmail.com');
define('SITE_LOCATION',  'Uyo, Akwa Ibom State, Nigeria');
define('SITE_WHATSAPP',  'https://wa.me/2349160439848');

/** PDO singleton — returns PDO on success, false on failure */
function db(): PDO|false {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('[PEM] DB connection failed: ' . $e->getMessage());
        if (defined('IS_API')) {
            http_response_code(503);
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'error' => 'Database unavailable']);
            exit;
        }
        // For page loads, return false so pages can show fallback data
        $pdo = false;
    }
    return $pdo;
}
