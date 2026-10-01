<?php
// ---------------------------------------------------------------------
// Admin bootstrap — loaded at the top of every admin page.
// Starts session, loads DB, and exposes CMS helpers.
// ---------------------------------------------------------------------

if (session_status() === PHP_SESSION_NONE) {
    // Harden the admin session cookie — block JS access, require HTTPS in
    // production, and lock navigation to same-site so it can't be sent
    // from a cross-origin form.
    $__isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
              || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'secure'   => $__isHttps,
        'samesite' => 'Lax',
    ]);
    // Admin uses its own session name so it doesn't stomp the frontend.
    session_name('sftx_admin');
    session_start();
}

require_once __DIR__ . '/../../inc/db.php';
require_once __DIR__ . '/helpers.php';

// --- Security headers for the admin UI ----------------------------------
if (!headers_sent()) {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header('X-Robots-Tag: noindex, nofollow');
    // CSP: allow-list only the CDNs we actually embed. 'unsafe-inline' for
    // styles/scripts is kept because admin pages ship inline handlers +
    // `<style>` blocks; removing it would require refactoring every form.
    header(
        "Content-Security-Policy: " .
        "default-src 'self'; " .
        "script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net; " .
        "style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com; " .
        "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:; " .
        "img-src 'self' data: blob: https:; " .
        "connect-src 'self'; " .
        "frame-ancestors 'none'; " .
        "base-uri 'self'; " .
        "form-action 'self';"
    );
}

// Enforce fingerprint + idle/absolute timeouts + session-id rotation.
admin_session_check();

// Derive a base URL for the admin UI regardless of where XAMPP serves it from.
$host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
$__isLocal = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false);
if ($__isLocal) {
    $base_url = "http://{$host}/southlakefloorstx/";
} else {
    // Whatever hostname served the request — works for any production domain
    // (southlakefloors.com, www.southlakefloors.com, staging subdomains, …).
    $base_url = "https://{$host}/";
}
$admin_url = $base_url . 'admin/';
// Production: files live directly at the document root (public_html).
// Local XAMPP:  files live under htdocs/southlakefloorstx/.
if ($__isLocal) {
    $base_path = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/southlakefloorstx/';
    if (!is_dir($base_path)) $base_path = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/';
} else {
    $base_path = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/';
}
