<?php
// ---------------------------------------------------------------------
// Shared CMS helpers: auth, CSRF, slug, upload/optimize, SEO, flash.
// ---------------------------------------------------------------------

if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

// ---------- Output helpers shared with the frontend -----------------
// These mirror the frontend versions in inc/conn.php so admin pages
// don't need to bootstrap the entire frontend init code.

if (!function_exists('asset_url')) {
    function asset_url($relativePath) {
        if (!$relativePath) return '';
        if (preg_match('#^https?://#i', $relativePath)) return $relativePath;
        global $base_url;
        return ($base_url ?? '/') . ltrim($relativePath, '/');
    }
}

if (!function_exists('pretty_date')) {
    function pretty_date($date, $format = 'M d, Y') {
        if (!$date) return '';
        $ts = is_numeric($date) ? (int)$date : strtotime($date);
        return $ts ? date($format, $ts) : '';
    }
}

if (!function_exists('excerpt_of')) {
    function excerpt_of($html, $len = 160) {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string)$html)));
        if (mb_strlen($text) <= $len) return $text;
        return rtrim(mb_substr($text, 0, $len)) . '…';
    }
}

// ---------- Site settings (shared with frontend) -------------------
if (!function_exists('settings_all')) {
    function settings_all() {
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
}
if (!function_exists('setting')) {
    function setting($key, $default = '') {
        $all = settings_all();
        $v = $all[$key] ?? '';
        return ($v !== '' && $v !== null) ? $v : $default;
    }
}
if (!function_exists('setting_set')) {
    function setting_set($key, $value) {
        global $pdo;
        if (!isset($pdo)) return false;
        $stmt = $pdo->prepare('INSERT INTO site_settings (key_name, value) VALUES (:k, :v) ON DUPLICATE KEY UPDATE value = VALUES(value)');
        return $stmt->execute([':k' => $key, ':v' => (string)$value]);
    }
}

// ---------- Auth -----------------------------------------------------

function admin_user() {
    return $_SESSION['admin'] ?? null;
}
function is_logged_in() {
    return !empty($_SESSION['admin']) && !empty($_SESSION['admin']['id']);
}
function require_login() {
    if (!is_logged_in()) {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false)
            ? "http://{$host}/southlakefloorstx/"
            : "https://{$host}/";
        header('Location: ' . $base . 'admin/login.php');
        exit;
    }
}
function login_admin($row) {
    global $pdo;
    session_regenerate_id(true);

    // Capture the PREVIOUS login so the dashboard can surface it — lets
    // the admin spot logins they didn't make.
    $prevAt = $row['last_login_at'] ?? null;
    $prevIp = $row['last_login_ip'] ?? null;

    // Fetch the latest session_epoch straight from DB — the caller's
    // SELECT may not include it, and we MUST record the current value
    // or admin_session_check() will treat this fresh session as revoked.
    $epoch = 0;
    try {
        $pdo->exec("ALTER TABLE admins ADD COLUMN session_epoch INT UNSIGNED NOT NULL DEFAULT 0");
    } catch (Throwable $e) { /* already exists */ }
    try {
        $stmt = $pdo->prepare('SELECT session_epoch FROM admins WHERE id = :id');
        $stmt->execute([':id' => (int)$row['id']]);
        $v = $stmt->fetchColumn();
        if ($v !== false) $epoch = (int)$v;
    } catch (Throwable $e) { /* column missing — keep 0 */ }

    $_SESSION['admin'] = [
        'id'    => (int)$row['id'],
        'name'  => $row['name'],
        'email' => $row['email'],
    ];
    $_SESSION['admin_fp']         = admin_fingerprint_hash();
    $_SESSION['admin_login_at']   = time();
    $_SESSION['admin_last_seen']  = time();
    $_SESSION['admin_last_rotate']= time();
    $_SESSION['admin_prev_login'] = ($prevAt ? ['at' => $prevAt, 'ip' => $prevIp] : null);
    $_SESSION['admin_epoch']      = $epoch;

    // Persist "current" login as the new last-login on the admin row.
    try {
        $pdo->prepare('UPDATE admins SET last_login_at = NOW(), last_login_ip = :ip, last_login_ua = :ua WHERE id = :id')
            ->execute([
                ':ip' => client_ip(),
                ':ua' => user_agent(),
                ':id' => (int)$row['id'],
            ]);
    } catch (Throwable $e) { /* non-fatal */ }
}
function logout_admin() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// ---------- Security: IP + UA helpers -------------------------------

if (!function_exists('client_ip')) {
    /**
     * Best-effort client IP. By default trusts only REMOTE_ADDR.
     * If you put the site behind a trusted proxy/CDN, set
     * TRUST_PROXY=1 in .env to honour X-Forwarded-For.
     */
    function client_ip() {
        if (getenv('TRUST_PROXY') === '1' && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($parts[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }
}

if (!function_exists('user_agent')) {
    function user_agent() {
        $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
        return mb_substr($ua, 0, 255);
    }
}

// ---------- Security: login attempts --------------------------------

function admin_login_log($email, $success, $reason = '') {
    global $pdo;
    if (!isset($pdo)) return;
    try {
        $pdo->prepare(
            'INSERT INTO admin_login_attempts (ip, username, user_agent, success, reason)
             VALUES (:ip, :u, :ua, :s, :r)'
        )->execute([
            ':ip' => client_ip(),
            ':u'  => mb_substr((string)$email, 0, 190),
            ':ua' => user_agent(),
            ':s'  => $success ? 1 : 0,
            ':r'  => mb_substr((string)$reason, 0, 60),
        ]);
    } catch (Throwable $e) { /* non-fatal */ }
}

/**
 * Brute-force gate. Returns seconds-to-unlock if the IP is currently
 * locked, 0 otherwise. Defaults: 5 failures in the last 15 minutes →
 * 15-minute lock-out window.
 */
function admin_ip_lockout_seconds($ip, $maxFails = 5, $windowMin = 15) {
    global $pdo;
    if (!isset($pdo)) return 0;
    try {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) AS c, MAX(attempted_at) AS last
             FROM admin_login_attempts
             WHERE ip = :ip AND success = 0
               AND attempted_at >= (NOW() - INTERVAL :w MINUTE)'
        );
        $stmt->bindValue(':ip', $ip);
        $stmt->bindValue(':w',  (int)$windowMin, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        if (!$row || (int)$row['c'] < $maxFails) return 0;
        $lastTs   = $row['last'] ? strtotime($row['last']) : time();
        $unlockAt = $lastTs + ($windowMin * 60);
        return max(0, $unlockAt - time());
    } catch (Throwable $e) {
        return 0;
    }
}

// ---------- Security: password reset --------------------------------

/**
 * Rate-limit reset requests per IP. Prevents mass-flooding the mail
 * queue or using /forgot as a user-enumeration oracle.
 */
function admin_reset_rate_limited($ip, $maxReq = 5, $windowMin = 60) {
    global $pdo;
    if (!isset($pdo)) return false;
    try {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM admin_password_resets
             WHERE requested_ip = :ip AND requested_at >= (NOW() - INTERVAL :w MINUTE)'
        );
        $stmt->bindValue(':ip', $ip);
        $stmt->bindValue(':w',  (int)$windowMin, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetchColumn() >= $maxReq;
    } catch (Throwable $e) { return false; }
}

/**
 * HTML password-reset email via the shared PHPMailer wrapper.
 * SMTP delivery kicks in automatically when SMTP_* env vars are set;
 * otherwise the wrapper falls back to PHP mail().
 */
function admin_send_password_reset_email($toEmail, $toName, $resetUrl) {
    require_once __DIR__ . '/../../inc/mailer.php';

    $siteLabel = setting('site_name', 'Southlake Floors TX');
    $name = $toName ?: 'there';
    $subject = "Reset your {$siteLabel} admin password";

    $esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    $bodyHtml =
        '<div style="font-family:Inter,Arial,sans-serif;max-width:560px;margin:0 auto;background:#fff;border:1px solid #ece5d6;border-radius:16px;overflow:hidden;">'
      . '<div style="background:linear-gradient(135deg,#0d0d0d 0%,#1a0f02 100%);padding:28px 30px;color:#fff;">'
      . '<div style="font-size:11px;letter-spacing:2px;color:#b28333;text-transform:uppercase;font-weight:700;">' . $esc($siteLabel) . '</div>'
      . '<div style="font-size:22px;font-weight:800;margin-top:6px;">Reset your admin password</div>'
      . '</div>'
      . '<div style="padding:28px 30px;color:#1a1a1a;line-height:1.6;font-size:14.5px;">'
      . '<p style="margin:0 0 14px;">Hi ' . $esc($name) . ',</p>'
      . '<p style="margin:0 0 14px;">We received a request to reset the password on your admin account. Click the button below to set a new password — this link is single-use and expires in 1 hour.</p>'
      . '<div style="text-align:center;margin:26px 0;">'
      . '<a href="' . $esc($resetUrl) . '" style="display:inline-block;padding:14px 28px;background:linear-gradient(180deg,#c89543 0%,#b28333 100%);color:#fff;text-decoration:none;border-radius:10px;font-weight:700;letter-spacing:.4px;">Set a new password</a>'
      . '</div>'
      . '<p style="margin:0 0 8px;font-size:12.5px;color:#6a6a6a;">Or copy &amp; paste this link:</p>'
      . '<p style="margin:0 0 18px;word-break:break-all;font-size:12px;color:#b28333;">' . $esc($resetUrl) . '</p>'
      . '<p style="margin:0;font-size:13px;color:#6a6a6a;border-top:1px solid #f0e5cc;padding-top:16px;">If you didn\'t request this, you can safely ignore this email — your current password will stay unchanged.</p>'
      . '</div>'
      . '<div style="background:#fff5e3;padding:12px 30px;text-align:center;font-size:11px;color:#6a4f16;letter-spacing:.5px;">© ' . date('Y') . ' ' . $esc($siteLabel) . '</div>'
      . '</div>';

    $res = send_mail($toEmail, $subject, $bodyHtml, ['from_name' => $siteLabel . ' Admin']);
    return !empty($res['sent']);
}

/**
 * On successful password change, invalidate any other active admin
 * sessions by bumping the `session_epoch` column. Every admin page
 * compares the session's stored epoch with the DB value; a mismatch =
 * forced logout. (column is added lazily so migration order doesn't
 * matter.)
 */
function admin_bump_session_epoch($adminId) {
    global $pdo;
    try {
        $pdo->exec("ALTER TABLE admins ADD COLUMN session_epoch INT UNSIGNED NOT NULL DEFAULT 0");
    } catch (Throwable $e) { /* column already exists */ }
    try {
        $pdo->prepare('UPDATE admins SET session_epoch = session_epoch + 1 WHERE id = :id')
            ->execute([':id' => (int)$adminId]);
    } catch (Throwable $e) { /* non-fatal */ }
}

// ---------- Security: session fingerprint + timeouts ----------------

function admin_fingerprint_hash() {
    // Bind to IP /24 + UA so a single mobile-tower IP shift doesn't
    // invalidate the session. Full UA is kept strict.
    $ip    = client_ip();
    $ipKey = $ip;
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        $p = explode('.', $ip);
        if (count($p) === 4) $ipKey = "{$p[0]}.{$p[1]}.{$p[2]}.0/24";
    }
    return hash('sha256', $ipKey . '|' . user_agent());
}

/**
 * Called from bootstrap on every admin page load. Enforces:
 *   - session fingerprint match
 *   - 30-minute idle timeout
 *   - 8-hour absolute timeout
 *   - session-id rotation every 15 minutes
 * Redirects to login on failure.
 */
function admin_session_check() {
    if (!is_logged_in()) return; // login.php is public; guarded by its own flow

    $now       = time();
    $loginAt   = $_SESSION['admin_login_at']   ?? $now;
    $lastSeen  = $_SESSION['admin_last_seen']  ?? $now;
    $rotate    = $_SESSION['admin_last_rotate']?? $now;
    $fpStored  = $_SESSION['admin_fp']         ?? '';
    $fpCurrent = admin_fingerprint_hash();

    $idleMax  = 30 * 60;       // 30 minutes
    $absMax   = 8  * 3600;     // 8 hours
    $rotateEv = 15 * 60;       // 15 minutes

    $expireFor = null;
    if ($fpStored && !hash_equals($fpStored, $fpCurrent))  $expireFor = 'fingerprint';
    elseif ($now - $lastSeen > $idleMax)                    $expireFor = 'idle';
    elseif ($now - $loginAt  > $absMax)                     $expireFor = 'absolute';
    else {
        // Cross-session kill-switch: if the admin's password was changed
        // elsewhere the DB `session_epoch` is bumped. Old sessions are
        // forced out on their next request.
        $sessEpoch = $_SESSION['admin_epoch'] ?? null;
        if ($sessEpoch !== null) {
            global $pdo;
            try {
                $stmt = $pdo->prepare('SELECT session_epoch FROM admins WHERE id = :id');
                $stmt->execute([':id' => (int)($_SESSION['admin']['id'] ?? 0)]);
                $dbEpoch = $stmt->fetchColumn();
                if ($dbEpoch !== false && (int)$dbEpoch !== (int)$sessEpoch) {
                    $expireFor = 'revoked';
                }
            } catch (Throwable $e) { /* table may not have the column yet — treat as OK */ }
        }
    }

    if ($expireFor) {
        logout_admin();
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false)
            ? "http://{$host}/southlakefloorstx/" : "https://{$host}/";
        header('Location: ' . $base . 'admin/login.php?sx=' . $expireFor);
        exit;
    }

    $_SESSION['admin_last_seen'] = $now;
    if ($now - $rotate > $rotateEv) {
        session_regenerate_id(true);
        $_SESSION['admin_last_rotate'] = $now;
    }
}

// ---------- PRG (Post / Redirect / Get) form helpers ----------------
// These kill the browser's "Confirm Form Resubmission" prompt on reload.
//
// Usage at top of a form page (after $form defaults are built):
//     [$errors, $restored] = form_state_restore();
//     if ($restored) $form = array_merge($form, $restored);
//
// Usage inside the POST handler when validation fails:
//     if ($errors) form_state_abort($errors, $form);   // 303 → same URL
//
// On success the page still redirects as before (header('Location: …')).

function form_state_key(): string {
    return md5(($_SERVER['REQUEST_URI'] ?? '/'));
}
function form_state_abort(array $errors, array $fields = []): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['form_state'][form_state_key()] = [
        'errors' => $errors,
        'fields' => $fields,
    ];
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    header('Location: ' . $uri, true, 303);
    exit;
}
function form_state_restore(): array {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $key = form_state_key();
    $s = $_SESSION['form_state'][$key] ?? null;
    if ($s) unset($_SESSION['form_state'][$key]);
    return [
        $s['errors'] ?? [],
        $s['fields'] ?? [],
    ];
}

// ---------- CSRF -----------------------------------------------------

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}
function csrf_check() {
    $t = $_POST['_token'] ?? '';
    return is_string($t) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
}
function require_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()) {
        http_response_code(419);
        die('Invalid security token. Go back and try again.');
    }
}

// ---------- Flash messages ------------------------------------------

function flash($type, $msg) {
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}
function flush_flash() {
    $out = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $out;
}

// ---------- Slug -----------------------------------------------------

function slugify($text) {
    $text = trim((string)$text);
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT//IGNORE', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = strtolower(trim($text, '-'));
    $text = preg_replace('~-+~', '-', $text);
    return $text ?: 'item';
}

function unique_slug(PDO $pdo, $table, $slug, $ignoreId = null) {
    $base = $slug ?: 'item';
    $candidate = $base;
    $i = 2;
    while (true) {
        if ($ignoreId) {
            $stmt = $pdo->prepare("SELECT id FROM {$table} WHERE slug = :s AND id <> :id LIMIT 1");
            $stmt->execute([':s' => $candidate, ':id' => $ignoreId]);
        } else {
            $stmt = $pdo->prepare("SELECT id FROM {$table} WHERE slug = :s LIMIT 1");
            $stmt->execute([':s' => $candidate]);
        }
        if (!$stmt->fetch()) return $candidate;
        $candidate = $base . '-' . $i++;
    }
}

// ---------- Upload / image optimization -----------------------------

/**
 * Handle an uploaded image: validate, optimize, store, and produce a thumbnail.
 * Returns ['path' => 'assets/images/<subdir>/name.jpg', 'thumb' => 'assets/images/<subdir>/thumbs/name.jpg']
 * or null on failure. Errors are stored in $errorMsg.
 *
 * @param array  $file       one entry from $_FILES
 * @param string $subdir     subdirectory under assets/images/ (e.g. "projects")
 * @param int    $maxWidth   resize if the image is wider than this
 * @param int    $thumbWidth width of the generated thumbnail
 * @param int    $quality    JPEG quality (1-100)
 */
function handle_image_upload($file, $subdir, &$errorMsg = null, $maxWidth = 1600, $thumbWidth = 400, $quality = 82) {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMsg = 'Upload error (code ' . (int)$file['error'] . ').';
        return null;
    }
    if ($file['size'] > 8 * 1024 * 1024) {
        $errorMsg = 'File too large (max 8 MB).';
        return null;
    }

    $tmp = $file['tmp_name'];
    $info = @getimagesize($tmp);
    if (!$info) {
        $errorMsg = 'Not a valid image.';
        return null;
    }

    $mime = $info['mime'];
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($mime, $allowed, true)) {
        $errorMsg = 'Unsupported image type.';
        return null;
    }

    // Resolve target directories under the site's assets folder.
    $root = $_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__, 3);
    // Walk from this helper file up to project root. Works the same on
    // local (htdocs/southlakefloorstx/) and production (public_html/).
    $projectRoot = realpath(__DIR__ . '/../../');
    if (!$projectRoot) $projectRoot = dirname(__DIR__, 2);
    $dir      = $projectRoot . '/assets/images/' . trim($subdir, '/');
    $thumbDir = $dir . '/thumbs';
    if (!is_dir($dir)      && !@mkdir($dir, 0777, true)      && !is_dir($dir)) {
        $errorMsg = 'Upload folder could not be created: ' . $dir;
        return null;
    }
    if (!is_dir($thumbDir) && !@mkdir($thumbDir, 0777, true) && !is_dir($thumbDir)) {
        $errorMsg = 'Thumbnail folder could not be created: ' . $thumbDir;
        return null;
    }
    // Ensure both folders are writable by the PHP process (Apache user may differ from shell user).
    @chmod($dir, 0777);
    @chmod($thumbDir, 0777);
    if (!is_writable($dir) || !is_writable($thumbDir)) {
        $errorMsg = 'Upload folder is not writable. Please set permissions on: ' . $dir;
        return null;
    }

    // Output file name — always .jpg for photos, preserve .png/.gif transparency.
    $ext = ($mime === 'image/png')  ? 'png'
         : (($mime === 'image/gif') ? 'gif'
         : (($mime === 'image/webp') ? 'webp' : 'jpg'));
    $basename = bin2hex(random_bytes(6)) . '-' . time() . '.' . $ext;

    $src = image_from_file($tmp, $mime);
    if (!$src) {
        $errorMsg = 'Unable to decode image (is GD installed?).';
        return null;
    }

    $w = imagesx($src);
    $h = imagesy($src);

    // Large image -> resize down while keeping aspect ratio.
    $mainImg = $src;
    if ($w > $maxWidth) {
        $newW = $maxWidth;
        $newH = (int)round($h * ($maxWidth / $w));
        $mainImg = imagecreatetruecolor($newW, $newH);
        preserve_alpha($mainImg, $ext);
        imagecopyresampled($mainImg, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
        $w = $newW; $h = $newH;
    }

    $mainPathAbs  = $dir . '/' . $basename;
    $thumbPathAbs = $thumbDir . '/' . $basename;

    $mainOk = image_to_file($mainImg, $mainPathAbs, $ext, $quality);

    // Thumbnail
    $tW = min($thumbWidth, $w);
    $tH = (int)round($h * ($tW / $w));
    $thumb = imagecreatetruecolor($tW, $tH);
    preserve_alpha($thumb, $ext);
    imagecopyresampled($thumb, $mainImg, 0, 0, 0, 0, $tW, $tH, $w, $h);
    $thumbOk = image_to_file($thumb, $thumbPathAbs, $ext, $quality);

    imagedestroy($thumb);
    if ($mainImg !== $src) imagedestroy($mainImg);
    imagedestroy($src);

    // Verify files were actually written — silent GD failures have bitten us before.
    if (!$mainOk || !is_file($mainPathAbs) || filesize($mainPathAbs) < 1) {
        @unlink($mainPathAbs);
        @unlink($thumbPathAbs);
        $errorMsg = 'Could not write image to disk. Check write permissions on assets/images/.';
        return null;
    }
    if (!$thumbOk || !is_file($thumbPathAbs)) {
        // Thumbnail failed but main image is fine — fall back to using the main image as its own thumb.
        $thumbPathAbs = $mainPathAbs;
    }

    $subdir = trim($subdir, '/');
    $thumbRel = ($thumbPathAbs === $mainPathAbs)
        ? "assets/images/{$subdir}/{$basename}"
        : "assets/images/{$subdir}/thumbs/{$basename}";
    return [
        'path'  => "assets/images/{$subdir}/{$basename}",
        'thumb' => $thumbRel,
    ];
}

function image_from_file($path, $mime) {
    switch ($mime) {
        case 'image/jpeg': return @imagecreatefromjpeg($path);
        case 'image/png':  return @imagecreatefrompng($path);
        case 'image/webp': return function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null;
        case 'image/gif':  return @imagecreatefromgif($path);
    }
    return null;
}

function preserve_alpha($img, $ext) {
    if ($ext === 'png' || $ext === 'webp' || $ext === 'gif') {
        imagealphablending($img, false);
        imagesavealpha($img, true);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $transparent);
    }
}

function image_to_file($img, $path, $ext, $quality = 82) {
    switch ($ext) {
        case 'png':  return (bool)@imagepng($img, $path, 6);
        case 'gif':  return (bool)@imagegif($img, $path);
        case 'webp': return function_exists('imagewebp') ? (bool)@imagewebp($img, $path, $quality) : false;
        default:     return (bool)@imagejpeg($img, $path, $quality);
    }
}

/** Delete an uploaded image + its thumbnail if they live under assets/images/. */
function delete_uploaded_image($relPath, $thumbRel = null) {
    if (!$relPath) return;
    $projectRoot = realpath(__DIR__ . '/../../');
    if (!$projectRoot) return;

    $targets = [$relPath];
    if ($thumbRel) $targets[] = $thumbRel;

    foreach ($targets as $p) {
        // Only delete files we manage (uploaded to projects/, blog/, services/, inventory/).
        if (!preg_match('#^assets/images/(projects|blog|services|site|inventory)/#', $p)) continue;
        $abs = $projectRoot . '/' . ltrim($p, '/');
        if (is_file($abs)) @unlink($abs);
    }
}

// ---------- Schema guards (run safely from any page) ----------------
// Create the clients table on first access so admins don't need to
// manually run a migration after pulling this feature.
if (!function_exists('ensure_clients_table')) {
    function ensure_clients_table(?PDO $db = null) {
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
}

// ---------- Validation ---------------------------------------------

// Material types offered for inventory slabs (admin/inventory*.php).
const INVENTORY_MATERIALS = ['granite', 'marble', 'quartzite', 'quartz', 'other'];

function v_required($v)      { return trim((string)$v) !== ''; }
function v_email($v)         { return (bool)filter_var($v, FILTER_VALIDATE_EMAIL); }
function v_max($v, $len)     { return mb_strlen((string)$v) <= $len; }
function v_date($v)          { $d = date_parse($v); return $d && !$d['errors'] && checkdate($d['month'] ?? 0, $d['day'] ?? 0, $d['year'] ?? 0); }

// ---------- SEO (frontend) -----------------------------------------

/**
 * Build a $seo array that parts/header.php renders. Defaults apply when a
 * field is empty.
 */
function seo_defaults($overrides = []) {
    $defaults = [
        'title'       => 'Southlake Floors TX | Expert Hardwood, Vinyl & Tile Flooring in DFW',
        'description' => 'Southlake Floors TX specializes in hardwood, vinyl, tile, and laminate flooring installation across the DFW area. Request your free estimate today.',
        'keywords'    => 'flooring Southlake TX, hardwood flooring DFW, vinyl flooring installation, tile flooring, laminate flooring, vinyl installation, flooring contractor Texas',
        'og_image'    => setting('logo_path', 'assets/images/logo-2.png'),
        'canonical'   => '',
    ];
    return array_merge($defaults, array_filter($overrides, function ($v) { return $v !== null && $v !== ''; }));
}
