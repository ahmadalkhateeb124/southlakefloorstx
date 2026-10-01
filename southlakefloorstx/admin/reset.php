<?php
require_once __DIR__ . '/inc/bootstrap.php';

// A logged-in admin shouldn't land here — send them to change password
// through the profile page instead.
if (is_logged_in()) {
    header('Location: ' . $admin_url . 'profile');
    exit;
}

/* Validate the token on every hit (GET shows the form, POST applies the
   change). Token is compared by SHA-256 hash so even a DB dump doesn't
   expose the raw reset URL. */

function __load_reset_token(\PDO $pdo, $raw) {
    if (!is_string($raw) || !preg_match('/^[a-f0-9]{64}$/', $raw)) return null;
    $hash = hash('sha256', $raw);
    $stmt = $pdo->prepare(
        'SELECT r.id, r.admin_id, r.expires_at, r.used_at,
                a.id AS aid, a.name, a.email
         FROM admin_password_resets r
         JOIN admins a ON a.id = r.admin_id
         WHERE r.token_hash = :h LIMIT 1'
    );
    $stmt->execute([':h' => $hash]);
    $row = $stmt->fetch();
    if (!$row)                                        return null;
    if ($row['used_at'] !== null)                     return null;
    if (strtotime($row['expires_at']) < time())       return null;
    return $row;
}

$token  = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$record = __load_reset_token($pdo, $token);

$invalid = ($record === null);
$errMsg  = null;
$okFlash = null;

if (!$invalid && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw1 = (string)($_POST['password']         ?? '');
    $pw2 = (string)($_POST['password_confirm'] ?? '');

    if (!csrf_check()) {
        $errMsg = 'Session expired. Please retry.';
    } elseif (mb_strlen($pw1) < 8) {
        $errMsg = 'Password must be at least 8 characters.';
    } elseif (!preg_match('/[A-Za-z]/', $pw1) || !preg_match('/\d/', $pw1)) {
        $errMsg = 'Password must contain at least one letter and one number.';
    } elseif ($pw1 !== $pw2) {
        $errMsg = 'The two passwords do not match.';
    } else {
        $hash = password_hash($pw1, PASSWORD_BCRYPT);

        // Atomically: update the password, mark token used, kill other sessions.
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE admins SET password_hash = :h WHERE id = :id')
                ->execute([':h' => $hash, ':id' => (int)$record['admin_id']]);

            $pdo->prepare('UPDATE admin_password_resets SET used_at = NOW() WHERE id = :id')
                ->execute([':id' => (int)$record['id']]);

            // Also burn any other unused tokens for this admin.
            $pdo->prepare('UPDATE admin_password_resets SET used_at = NOW()
                           WHERE admin_id = :aid AND used_at IS NULL AND id != :rid')
                ->execute([':aid' => (int)$record['admin_id'], ':rid' => (int)$record['id']]);

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            $errMsg = 'Could not save the new password. Try again.';
        }

        if (!$errMsg) {
            admin_bump_session_epoch((int)$record['admin_id']);          // log out everywhere else
            admin_login_log($record['email'], true, 'password_reset');
            $_SESSION['login_flash_ok'] = 'Your password has been updated. Sign in with your new password.';
            header('Location: ' . $admin_url . 'login', true, 303);
            exit;
        }
    }
}

$__logo = setting('logo_path', 'assets/images/logo-2.png');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Reset password — Southlake Floors TX</title>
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
                <i class="fa-solid fa-shield-halved"></i>
                Account recovery
            </span>
            <h1 class="auth-pitch__title">Choose a strong<br>new password</h1>
            <p class="auth-pitch__desc">Pick a password at least 8 characters long that mixes letters and numbers. Any other active admin sessions will be signed out automatically.</p>
            <ul class="auth-pitch__list">
                <li><span class="dot"></span> Minimum 8 characters</li>
                <li><span class="dot"></span> Must include letters and numbers</li>
                <li><span class="dot"></span> One-time link, single use</li>
                <li><span class="dot"></span> Other sessions signed out</li>
            </ul>
        </div>
    </aside>

    <main class="auth-split__form">
        <div class="auth-form__inner">
            <div class="auth-form__brand">
                <img src="<?= e(asset_url($__logo)) ?>" alt="Southlake Floors TX">
                <span>Southlake Floors TX</span>
            </div>

            <?php if ($invalid): ?>
                <h2 class="auth-form__title">Link is invalid</h2>
                <p class="auth-form__sub">This reset link is expired, already used, or malformed.</p>
                <div class="alert error">Reset links expire after 1 hour and can only be used once. Request a fresh one below.</div>
                <a href="<?= e($admin_url) ?>forgot" class="btn block big" style="text-decoration:none;text-align:center"><i class="fa-solid fa-key"></i> Request a new link</a>
                <div class="auth-form__footer">
                    <a href="<?= e($admin_url) ?>login" class="auth-form__back"><i class="fa-solid fa-arrow-left"></i> Back to sign in</a>
                    <span>© <?= date('Y') ?> Southlake Floors TX</span>
                </div>
            <?php else: ?>
                <h2 class="auth-form__title">Set a new password</h2>
                <p class="auth-form__sub">You&rsquo;re resetting the password for <strong><?= e($record['email']) ?></strong>.</p>

                <?php if ($errMsg): ?>
                    <div class="alert error"><?= e($errMsg) ?></div>
                <?php endif; ?>

                <form method="post" autocomplete="off" class="auth-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= e($token) ?>">

                    <div class="field">
                        <label for="r-pw">New password</label>
                        <div class="auth-pw-wrap">
                            <input id="r-pw" type="password" name="password" placeholder="At least 8 characters" required autofocus minlength="8">
                            <button type="button" class="auth-pw-toggle" aria-label="Toggle password visibility" onclick="var i=document.getElementById('r-pw');var s=this.querySelector('i');if(i.type==='password'){i.type='text';s.className='fa-solid fa-eye-slash';}else{i.type='password';s.className='fa-solid fa-eye';}"><i class="fa-solid fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="field">
                        <label for="r-pw2">Confirm new password</label>
                        <input id="r-pw2" type="password" name="password_confirm" placeholder="Re-type it" required minlength="8">
                    </div>

                    <button type="submit" class="btn block big">
                        <i class="fa-solid fa-check"></i> Update password
                    </button>
                </form>

                <div class="auth-form__footer">
                    <a href="<?= e($admin_url) ?>login" class="auth-form__back"><i class="fa-solid fa-arrow-left"></i> Back to sign in</a>
                    <span>© <?= date('Y') ?> Southlake Floors TX</span>
                </div>
            <?php endif; ?>
        </div>
    </main>

</div>
</body>
</html>
