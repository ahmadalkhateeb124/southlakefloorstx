<?php
date_default_timezone_set('Asia/Amman');

// Load .env before anything that may read env vars.
require_once __DIR__ . '/env.php';

$url        = $_SERVER['HTTP_HOST'] ?? 'localhost';
$__isLocal  = ($url === 'localhost' || strpos($url, 'localhost') !== false || strpos($url, '127.0.0.1') !== false);
$__isHttps  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
           || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
           || ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443);
$__isProd   = !$__isLocal;

// ---------- Error handling ----------------------------------------------
// On production: log to a file under /logs, never show messages on screen.
// On localhost: show errors inline for fast feedback.
error_reporting(E_ALL);
if ($__isProd) {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    $__logDir = __DIR__ . '/../logs';
    if (!is_dir($__logDir)) @mkdir($__logDir, 0755, true);
    if (is_dir($__logDir) && is_writable($__logDir)) {
        ini_set('error_log', $__logDir . '/php-error.log');
    }
} else {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
}

// ---------- Session ------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    // Harden the session cookie — HTTPS-only in prod, HTTPOnly, SameSite=Lax.
    $cp = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => $cp['lifetime'],
        'path'     => $cp['path'] ?: '/',
        'domain'   => $cp['domain'] ?? '',
        'secure'   => $__isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ---------- Security headers (production only) --------------------------
// Defensive set — chosen to be safe with the existing third-party scripts
// (Google Analytics, Google Fonts) and the inline styles already in pages.
// No CSP here — adding one safely needs a per-page allowlist of scripts.
if ($__isProd && !headers_sent()) {
    if ($__isHttps) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

if ($__isLocal) {
    $base_url  = "http://{$url}/southlakefloorstx/";
    $base_path = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/southlakefloorstx/';
} else {
    // Use whatever hostname the request came in on — works for
    // southlakefloors.com, www.southlakefloors.com, staging subdomains, etc.
    $__scheme  = $__isHttps ? 'https' : 'http';
    $base_url  = "{$__scheme}://{$url}/";
    $base_path = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/';
}

// Shared PDO connection for CMS.
require_once __DIR__ . '/db.php';

// Language cookie (preserved from original site).
if (!isset($_COOKIE['lang'])) {
    $lang = 'En';
    @setcookie('lang', $lang, time() + (86400 * 30), "/");
} else {
    $lang = $_COOKIE['lang'];
}

function CheckLang($arabicText, $englishText)
{
    $lang = isset($_COOKIE['lang']) ? $_COOKIE['lang'] : 'En';
    return $lang === 'Ar' ? $arabicText : $englishText;
}

// ---------------------------------------------------------------------
// Output helpers used by the public frontend.
// ---------------------------------------------------------------------

/** HTML-escape for safe output. */
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/** Absolute URL for an asset/page relative to the site root. */
function site_url($path = '')
{
    global $base_url;
    return $base_url . ltrim($path, '/');
}

/**
 * Resolve a stored image path.
 * Stored values are relative to the site root (e.g. "assets/images/projects/foo.jpg").
 * Returns an empty string when the value is blank so callers can fall back.
 */
function asset_url($relativePath)
{
    if (!$relativePath) return '';
    if (preg_match('#^https?://#i', $relativePath)) return $relativePath;
    global $base_url;
    return $base_url . ltrim($relativePath, '/');
}

/** Format a date stored in the DB (Y-m-d) into a human-friendly string. */
function pretty_date($date, $format = 'M d, Y')
{
    if (!$date) return '';
    $ts = is_numeric($date) ? (int)$date : strtotime($date);
    return $ts ? date($format, $ts) : '';
}

/** Trim a string of HTML to a plain-text preview of $len chars. */
function excerpt_of($html, $len = 160)
{
    $text = trim(preg_replace('/\s+/', ' ', strip_tags((string)$html)));
    if (mb_strlen($text) <= $len) return $text;
    return rtrim(mb_substr($text, 0, $len)) . '…';
}

/**
 * Load all site_settings rows once per request as an associative array.
 * Returns [] if the table is missing (fresh install without migration).
 */
function settings_all()
{
    static $cache = null;
    if ($cache !== null) return $cache;
    $cache = [];
    global $pdo;
    if (!isset($pdo)) return $cache;
    try {
        $rows = $pdo->query('SELECT key_name, value FROM site_settings')->fetchAll();
        foreach ($rows as $r) $cache[$r['key_name']] = $r['value'];
    } catch (Throwable $e) { $cache = []; }
    return $cache;
}

/** Read a single setting with a fallback default. */
function setting($key, $default = '')
{
    $all = settings_all();
    $v = $all[$key] ?? '';
    return ($v !== '' && $v !== null) ? $v : $default;
}

/** Upsert a single setting value. */
function setting_set($key, $value)
{
    global $pdo;
    if (!isset($pdo)) return false;
    $stmt = $pdo->prepare('INSERT INTO site_settings (key_name, value) VALUES (:k, :v) ON DUPLICATE KEY UPDATE value = VALUES(value)');
    return $stmt->execute([':k' => $key, ':v' => (string)$value]);
}

/**
 * Fetch an admin-managed page (Privacy, Terms, ...) by its slug.
 * Returns ['title' => ..., 'body' => ...] or null when the migration hasn't run.
 */
function site_page($slug)
{
    global $pdo;
    if (!isset($pdo)) return null;
    try {
        $stmt = $pdo->prepare('SELECT slug, title, body, updated_at FROM site_pages WHERE slug = :s LIMIT 1');
        $stmt->execute([':s' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/**
 * Active FAQ items (question, answer) ordered by sort_order.
 * Returns [] when the faq_items table doesn't exist yet.
 */
function faq_items_all()
{
    global $pdo;
    if (!isset($pdo)) return [];
    try {
        return $pdo->query('SELECT id, question, answer FROM faq_items WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

/** Reduce a display phone number to a clean tel: href ("+682-306-2532" -> "+6823062532"). */
function tel_href($phone)
{
    return preg_replace('/[^\d+]/', '', (string)$phone);
}

// ---------------------------------------------------------------------
// CSRF — shared by frontend contact forms. Admin has its own copy in
// admin/inc/helpers.php (same implementation, kept separate to avoid
// cross-loading).
// ---------------------------------------------------------------------
if (!function_exists('csrf_token')) {
    function csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
if (!function_exists('csrf_field')) {
    function csrf_field() {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}
if (!function_exists('csrf_check')) {
    function csrf_check() {
        $t = $_POST['_token'] ?? '';
        return is_string($t) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
    }
}

/**
 * Create the clients table on first access so the /clients page works
 * even if the admin hasn't run the latest schema.sql yet.
 */
function ensure_clients_table(?PDO $db = null)
{
    static $done = false;
    if ($done) return;
    if ($db === null) {
        global $pdo;
        $db = $pdo ?? null;
    }
    if (!$db) return;
    try {
        $db->exec("
            CREATE TABLE IF NOT EXISTS `clients` (
              `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `name`           VARCHAR(200) NOT NULL,
              `website_url`    VARCHAR(500) NULL,
              `logo_path`      VARCHAR(255) NULL,
              `logo_thumb`     VARCHAR(255) NULL,
              `sort_order`     INT NOT NULL DEFAULT 0,
              `is_published`   TINYINT(1) NOT NULL DEFAULT 1,
              `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_clients_published` (`is_published`, `sort_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        $done = true;
    } catch (Throwable $e) { /* fail quietly */ }
}
