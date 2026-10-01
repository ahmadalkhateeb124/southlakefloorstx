<?php
// ---------------------------------------------------------------------
// PDO connection (shared by frontend, admin and run.php).
// Picks the database automatically — nothing to edit when deploying:
//   - localhost / 127.0.0.1 / CLI  → local XAMPP database
//   - any other host               → live (Hostinger) database
// From a shell on the live server, run.php sets APP_ENV=production
// (php run.php --live) so the CLI uses the live credentials too.
// ---------------------------------------------------------------------

require_once __DIR__ . '/env.php';

$__dbHost  = $_SERVER['HTTP_HOST'] ?? 'localhost';
$__dbLocal = getenv('APP_ENV') !== 'production'
          && (PHP_SAPI === 'cli'
              || strpos($__dbHost, 'localhost') !== false
              || strpos($__dbHost, '127.0.0.1') !== false);

if ($__dbLocal) {
    // XAMPP (local)
    $DB_HOST = '127.0.0.1';
    $DB_NAME = 'texas_flooring_cms';
    $DB_USER = 'root';
    $DB_PASS = '';
} else {
    // Hostinger (live) — credentials live in inc/secrets.php (not in git).
    $__secrets = is_file(__DIR__ . '/secrets.php') ? (require __DIR__ . '/secrets.php') : [];
    $__live    = $__secrets['live_db'] ?? [];
    $DB_HOST = $__live['host'] ?? 'localhost';
    $DB_NAME = $__live['name'] ?? '';
    $DB_USER = $__live['user'] ?? '';
    $DB_PASS = $__live['pass'] ?? '';
}
$DB_PORT = '3306';
$DB_CONNECT_ERROR = null;

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (Throwable $e) {
    $DB_CONNECT_ERROR = $e->getMessage();
    // Fail soft on the public frontend so users still see the page.
    // Admin panel wraps this file and shows a proper error.
    if (PHP_SAPI !== 'cli' && strpos($_SERVER['REQUEST_URI'] ?? '', '/admin') !== false) {
        http_response_code(500);
        die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
    }
    $pdo = null;
}
