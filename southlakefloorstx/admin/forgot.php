<?php
require_once __DIR__ . '/inc/bootstrap.php';

if (is_logged_in()) {
    header('Location: ' . $admin_url . 'dashboard');
    exit;
}

/* POST → Redirect → GET. Intentionally returns the same success message
   whether or not the email matches a real account, so `/forgot` can't
   be used to enumerate valid admin emails. */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    // Bot guards
    $honey = (string)($_POST['website'] ?? '');
    $ts    = (int)($_POST['form_ts']    ?? 0);
    $isBot = ($honey !== '') || ($ts > 0 && (time() - $ts) < 1);

    $ip = client_ip();
    $errMsg  = null;
    $okMsg   = null;

    if (!csrf_check()) {
        $errMsg = 'Session expired. Please try again.';
    } elseif ($isBot) {
        // Silently pretend success for bots.
        $okMsg = 'If that email is on file, a reset link has been sent.';
    } elseif (admin_reset_rate_limited($ip)) {
        $errMsg = 'Too many reset requests from your network. Try again in an hour.';
    } elseif (!v_email($email)) {
        $errMsg = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email FROM admins WHERE email = :e LIMIT 1');
        $stmt->execute([':e' => $email]);
        $admin = $stmt->fetch();

        if ($admin) {
            // Invalidate any older unused tokens for this admin.
            $pdo->prepare('UPDATE admin_password_resets SET used_at = NOW() WHERE admin_id = :id AND used_at IS NULL')
                ->execute([':id' => (int)$admin['id']]);

            $raw    = bin2hex(random_bytes(32));       // 64-char hex
            $hash   = hash('sha256', $raw);
            $expAt  = date('Y-m-d H:i:s', time() + 3600); // 1 hour
            $pdo->prepare(
                'INSERT INTO admin_password_resets (admin_id, token_hash, expires_at, requested_ip)
                 VALUES (:aid, :th, :exp, :ip)'
            )->execute([
                ':aid' => (int)$admin['id'],
                ':th'  => $hash,
                ':exp' => $expAt,
                ':ip'  => $ip,
            ]);

            $resetUrl = $admin_url . 'reset?token=' . $raw;
            $sent = admin_send_password_reset_email($admin['email'], $admin['name'] ?? '', $resetUrl);
            admin_login_log($email, false, $sent ? 'reset_sent' : 'reset_queued');

            // If mail() isn't wired on this environment, log the link to
            // the error log (admin-only, never reach the HTTP response).
            if (!$sent) {
                error_log('[admin] password reset link for ' . $email . ': ' . $resetUrl);
            }
        } else {
            admin_login_log($email, false, 'reset_unknown');
        }

        $okMsg = 'If that email is on file, a reset link has been sent.';
    }

    $_SESSION['forgot_flash'] = $errMsg ? ['err' => $errMsg] : ['ok' => $okMsg];
    header('Location: ' . $admin_url . 'forgot', true, 303);
    exit;
}

$flash = $_SESSION['forgot_flash'] ?? [];
unset($_SESSION['forgot_flash'], $_SESSION['forgot_dev_link']);

$__logo = setting('logo_path', 'assets/images/logo-2.png');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Forgot password — Southlake Floors TX</title>
    <?php $__adminFav = function_exists('setting') ? trim((string)setting('favicon_path', '')) : ''; ?>
    <link rel="icon"          href="<?= e($base_url) ?><?= e($__adminFav ?: 'assets/images/site/favicon-64.png') ?>" type="image/png">
    <link rel="shortcut icon" href="<?= e($base_url) ?><?= e($__adminFav ?: 'assets/images/site/favicon-64.png') ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= e($base_url) ?><?= e($__adminFav ?: 'assets/images/site/apple-touch-icon.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php $__cssV = @filemtime(__DIR__ . '/assets/css/admin.css') ?: time(); ?>
    <link rel="stylesheet" href="<?= e($admin_url) ?>assets/css/admin.css?v=<?= (int)$__cssV ?>">
</head>
<body class="admin-body auth-split">
<div class="auth-split__wrap">

    <aside class="auth-split__pitch">
        <div class="auth-pitch__glow"></div>
        <div class="auth-pitch__inner">
            <span class="auth-pitch__brand-pill">
                <i class="fa-solid fa-key"></i>
                Account recovery
            </span>
            <h1 class="auth-pitch__title">Reset your password<br>in a minute</h1>
            <p class="auth-pitch__desc">Enter the email tied to your admin account and we&rsquo;ll send a single-use link. The link expires in 1 hour.</p>
            <ul class="auth-pitch__list">
                <li><span class="dot"></span> Single-use reset link</li>
                <li><span class="dot"></span> Expires after 1 hour</li>
                <li><span class="dot"></span> Rate-limited to stop abuse</li>
                <li><span class="dot"></span> Signs out other active sessions</li>
            </ul>
        </div>
    </aside>

    <main class="auth-split__form">
        <div class="auth-form__inner">
            <div class="auth-form__brand">
                <img src="<?= e(asset_url($__logo)) ?>" alt="Southlake Floors TX">
                <span>Southlake Floors TX</span>
            </div>

            <h2 class="auth-form__title">Forgot password?</h2>
            <p class="auth-form__sub">Enter your admin email and we&rsquo;ll send a reset link.</p>

            <?php if (!empty($flash['err'])): ?>
                <div class="alert error"><?= e($flash['err']) ?></div>
            <?php endif; ?>
            <?php if (!empty($flash['ok'])): ?>
                <div class="alert success"><?= e($flash['ok']) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off" class="auth-form">
                <?= csrf_field() ?>
                <input type="hidden" name="form_ts" value="<?= time() ?>">
                <div aria-hidden="true" style="position:absolute;left:-9999px;top:-9999px;height:0;width:0;overflow:hidden">
                    <label>Website (leave blank)<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="field">
                    <label for="f-email">Email</label>
                    <input id="f-email" type="email" name="email" placeholder="you@example.com" required autofocus>
                </div>
                <button type="submit" class="btn block big">
                    <i class="fa-solid fa-paper-plane"></i> Send reset link
                </button>
            </form>

            <div class="auth-form__footer">
                <a href="<?= e($admin_url) ?>login" class="auth-form__back"><i class="fa-solid fa-arrow-left"></i> Back to sign in</a>
                <span>© <?= date('Y') ?> Southlake Floors TX</span>
            </div>
        </div>
    </main>

</div>
</body>
</html>
