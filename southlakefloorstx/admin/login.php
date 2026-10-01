<?php
require_once __DIR__ . '/inc/bootstrap.php';

if (is_logged_in()) {
    header('Location: ' . $admin_url . 'dashboard.php');
    exit;
}

/* POST → Redirect → GET: any rejected POST ends with a Location header
   so the browser never prompts "resubmit this form?" on reload. The
   error + email prefill are carried one-shot through the session. */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    $honey = (string)($_POST['website'] ?? '');
    $ts    = (int)($_POST['form_ts']    ?? 0);
    $isBot = ($honey !== '') || ($ts > 0 && (time() - $ts) < 1);

    $lockFor = admin_ip_lockout_seconds(client_ip());

    $failMsg = null;
    if ($lockFor > 0) {
        admin_login_log($email, false, 'ip_locked');
        $mins = (int)ceil($lockFor / 60);
        $failMsg = "Too many failed attempts from your network. Try again in {$mins} minute(s).";
    } elseif (!csrf_check()) {
        admin_login_log($email, false, 'csrf');
        $failMsg = 'Session expired. Please sign in again.';
    } elseif ($isBot) {
        admin_login_log($email, false, 'bot');
        $failMsg = 'Invalid email or password.';
    } else {
        $password = (string)($_POST['password'] ?? '');
        if (!v_email($email) || !v_required($password)) {
            admin_login_log($email, false, 'invalid_input');
            $failMsg = 'Please enter a valid email and password.';
        } else {
            $stmt = $pdo->prepare('SELECT id, name, email, password_hash, last_login_at, last_login_ip FROM admins WHERE email = :e LIMIT 1');
            $stmt->execute([':e' => $email]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password_hash'])) {
                if (password_needs_rehash($admin['password_hash'], PASSWORD_BCRYPT)) {
                    $pdo->prepare('UPDATE admins SET password_hash = :h WHERE id = :id')
                        ->execute([':h' => password_hash($password, PASSWORD_BCRYPT), ':id' => $admin['id']]);
                }
                admin_login_log($email, true, 'ok');
                login_admin($admin);
                header('Location: ' . $admin_url . 'dashboard.php');
                exit;
            }
            admin_login_log($email, false, $admin ? 'bad_password' : 'unknown_user');
            $failMsg = 'Invalid email or password.';
        }
    }

    // Stash one-shot feedback for the GET redirect, then PRG.
    $_SESSION['login_flash_error'] = $failMsg;
    $_SESSION['login_flash_email'] = $email;
    header('Location: ' . $admin_url . 'login.php', true, 303);
    exit;
}

// Read + clear one-shot flashes (shows on the redirected GET, reloads → blank).
$error   = $_SESSION['login_flash_error'] ?? null;
$success = $_SESSION['login_flash_ok']    ?? null;
$notice  = null;
$prefill_email = $_SESSION['login_flash_email'] ?? '';
unset($_SESSION['login_flash_error'], $_SESSION['login_flash_email'], $_SESSION['login_flash_ok']);

// Friendly session-expiry notices (set by admin_session_check before redirect).
if (!$error && ($_GET['sx'] ?? '') !== '') {
    $sx = $_GET['sx'];
    $msg = [
        'idle'        => 'You were signed out after 30 minutes of inactivity.',
        'absolute'    => 'Your session reached its maximum length. Please sign in again.',
        'fingerprint' => 'Your session was ended because the network or browser changed.',
    ];
    $notice = $msg[$sx] ?? null;
}

$__logo = setting('logo_path', 'assets/images/logo-2.png');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Sign In — Southlake Floors TX</title>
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

    <!-- LEFT: dark pitch panel -->
    <aside class="auth-split__pitch">
        <div class="auth-pitch__glow"></div>
        <div class="auth-pitch__inner">
            <span class="auth-pitch__brand-pill">
                <i class="fa-solid fa-shield-halved"></i>
                Southlake Floors Admin Portal
            </span>
            <h1 class="auth-pitch__title">Run your flooring<br>business with ease.</h1>
            <p class="auth-pitch__desc">Everything you need to run your work &mdash; projects, clients, and customer inquiries &mdash; in one simple place.</p>
            <ul class="auth-pitch__list">
                <li><span class="dot"></span> Projects &amp; photo gallery</li>
                <li><span class="dot"></span> Blog &amp; page editor</li>
                <li><span class="dot"></span> Customer inquiries &amp; instant alerts</li>
                <li><span class="dot"></span> Clients, services &amp; FAQ in one place</li>
            </ul>
        </div>
    </aside>

    <!-- RIGHT: login form -->
    <main class="auth-split__form">
        <div class="auth-form__inner">
            <div class="auth-form__brand">
                <img src="<?= e(asset_url($__logo)) ?>" alt="Southlake Floors TX">
                <span>Southlake Floors TX</span>
            </div>

            <h2 class="auth-form__title">Welcome back</h2>
            <p class="auth-form__sub mb-3">Sign in to your dashboard. Authorized accounts only.</p>

            <?php if ($success): ?>
                <div class="alert success"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($notice): ?>
                <div class="alert info"><?= e($notice) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" autocomplete="off" class="auth-form">
                <?= csrf_field() ?>
                <input type="hidden" name="form_ts" value="<?= time() ?>">
                <div aria-hidden="true" style="position:absolute;left:-9999px;top:-9999px;height:0;width:0;overflow:hidden">
                    <label>Website (leave blank)<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <div class="field">
                    <label for="auth-email">Email</label>
                    <input id="auth-email" type="email" name="email" value="<?= e($prefill_email) ?>" placeholder="you@example.com" required autofocus>
                </div>
                <div class="field">
                    <div class="auth-label-row">
                        <label for="auth-pw">Password</label>
                        <a href="<?= e($admin_url) ?>forgot" class="auth-forgot-link">Forgot password?</a>
                    </div>
                    <div class="auth-pw-wrap">
                        <input id="auth-pw" type="password" name="password" placeholder="••••••••" required>
                        <button type="button" class="auth-pw-toggle" aria-label="Toggle password visibility" onclick="var i=document.getElementById('auth-pw'); var s=this.querySelector('i'); if(i.type==='password'){i.type='text';s.className='fa-solid fa-eye-slash';}else{i.type='password';s.className='fa-solid fa-eye';}"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn block big">
                    Sign in <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="auth-form__footer">
                <a href="<?= e($base_url) ?>" class="auth-form__back"><i class="fa-solid fa-arrow-left"></i> Back to website</a>
                <span>© <?= date('Y') ?> Southlake Floors TX · All rights reserved</span>
            </div>
        </div>
    </main>

</div>
</body>
</html>
