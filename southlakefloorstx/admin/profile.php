<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

$me = admin_user();
$stmt = $pdo->prepare('SELECT id, name, email FROM admins WHERE id = :id');
$stmt->execute([':id' => $me['id']]);
$admin = $stmt->fetch();

[$errors, ] = form_state_restore();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'profile') {
        $name  = trim($_POST['name']  ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!v_required($name))       $errors['name']  = 'Name is required.';
        if (!v_email($email))         $errors['email'] = 'Valid email required.';

        if (!$errors) {
            $chk = $pdo->prepare('SELECT id FROM admins WHERE email = :e AND id <> :id');
            $chk->execute([':e' => $email, ':id' => $admin['id']]);
            if ($chk->fetch()) {
                $errors['email'] = 'Email already in use.';
            } else {
                $pdo->prepare('UPDATE admins SET name = :n, email = :e WHERE id = :id')
                    ->execute([':n' => $name, ':e' => $email, ':id' => $admin['id']]);
                $_SESSION['admin']['name']  = $name;
                $_SESSION['admin']['email'] = $email;
                $admin['name']  = $name;
                $admin['email'] = $email;
                flash('success', 'Profile updated.');
                $__rt = preg_replace('/[^a-z0-9_-]/i', '', $_POST['return_tab'] ?? '');
            header('Location: ' . $admin_url . 'profile.php' . ($__rt ? '#' . $__rt : '')); exit;
            }
        }
    }

    if ($action === 'password') {
        $current = (string)($_POST['current_password'] ?? '');
        $new     = (string)($_POST['new_password']     ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        $row = $pdo->prepare('SELECT password_hash FROM admins WHERE id = :id');
        $row->execute([':id' => $admin['id']]);
        $hash = $row->fetchColumn();

        if (!password_verify($current, $hash))  $errors['current_password'] = 'Current password is wrong.';
        if (strlen($new) < 8)                    $errors['new_password']    = 'New password must be at least 8 characters.';
        if ($new !== $confirm)                   $errors['confirm_password'] = 'Passwords do not match.';

        if (!$errors) {
            $pdo->prepare('UPDATE admins SET password_hash = :h WHERE id = :id')
                ->execute([':h' => password_hash($new, PASSWORD_BCRYPT), ':id' => $admin['id']]);
            flash('success', 'Password changed.');
            $__rt = preg_replace('/[^a-z0-9_-]/i', '', $_POST['return_tab'] ?? '');
            header('Location: ' . $admin_url . 'profile.php' . ($__rt ? '#' . $__rt : '')); exit;
        }
    }

    if ($action === 'favicon') {
        $currentFav = setting('favicon_path', '');
        $newFav     = $currentFav;

        if (!empty($_FILES['favicon']) && ($_FILES['favicon']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $uploadErr = null;
            // Favicons should be square-ish; cap 512×512 is plenty for Android/PWA icons.
            $res = handle_image_upload($_FILES['favicon'], 'site', $uploadErr, 512, 256, 92);
            if ($res) {
                if ($currentFav && strpos($currentFav, 'assets/images/site/') === 0) {
                    delete_uploaded_image($currentFav);
                }
                $newFav = $res['path'];
            } else {
                $errors['favicon'] = $uploadErr ?: 'Could not save the favicon.';
            }
        }

        if (!empty($_POST['remove_favicon']) && !isset($errors['favicon'])) {
            if ($currentFav && strpos($currentFav, 'assets/images/site/') === 0) {
                delete_uploaded_image($currentFav);
            }
            $newFav = '';
        }

        if (!$errors) {
            setting_set('favicon_path', $newFav);
            flash('success', 'Favicon updated.');
            $__rt = preg_replace('/[^a-z0-9_-]/i', '', $_POST['return_tab'] ?? '');
            header('Location: ' . $admin_url . 'profile.php' . ($__rt ? '#' . $__rt : '')); exit;
        }
    }

    if ($action === 'branding') {
        $currentLogo = setting('logo_path', 'assets/images/logo-2.png');
        $newLogo     = $currentLogo;

        if (!empty($_FILES['logo']) && ($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $uploadErr = null;
            // Keep the uploaded file reasonably small — max 600px wide is plenty for header/footer logos.
            $res = handle_image_upload($_FILES['logo'], 'site', $uploadErr, 600, 300, 90);
            if ($res) {
                // Remove the previous uploaded logo (never the default shipped asset).
                if ($currentLogo && strpos($currentLogo, 'assets/images/site/') === 0) {
                    delete_uploaded_image($currentLogo);
                }
                $newLogo = $res['path'];
            } else {
                $errors['logo'] = $uploadErr ?: 'Could not save the logo.';
            }
        }

        if (!empty($_POST['remove_logo']) && !isset($errors['logo'])) {
            if ($currentLogo && strpos($currentLogo, 'assets/images/site/') === 0) {
                delete_uploaded_image($currentLogo);
            }
            $newLogo = 'assets/images/logo-2.png';
        }

        if (!$errors) {
            setting_set('logo_path', $newLogo);
            flash('success', 'Logo updated.');
            $__rt = preg_replace('/[^a-z0-9_-]/i', '', $_POST['return_tab'] ?? '');
            header('Location: ' . $admin_url . 'profile.php' . ($__rt ? '#' . $__rt : '')); exit;
        }
    }

    if ($action === 'socials') {
        $fields = ['social_facebook', 'social_instagram', 'social_twitter', 'social_youtube'];
        foreach ($fields as $f) {
            $v = trim($_POST[$f] ?? '');
            if ($v !== '' && !filter_var($v, FILTER_VALIDATE_URL)) {
                $errors[$f] = 'Enter a full URL (e.g. https://…).';
            }
        }
        if (!$errors) {
            foreach ($fields as $f) setting_set($f, trim($_POST[$f] ?? ''));
            flash('success', 'Social links saved.');
            $__rt = preg_replace('/[^a-z0-9_-]/i', '', $_POST['return_tab'] ?? '');
            header('Location: ' . $admin_url . 'profile.php' . ($__rt ? '#' . $__rt : '')); exit;
        }
    }

    if ($action === 'contact') {
        $phone    = trim($_POST['contact_phone']   ?? '');
        $address  = trim($_POST['contact_address'] ?? '');
        $notify   = trim($_POST['lead_notify_email'] ?? '');
        $mapInput = trim($_POST['contact_map_embed'] ?? '');

        if ($phone !== '' && !preg_match('/^[\d+()\-\s]{5,40}$/', $phone)) {
            $errors['contact_phone'] = 'Use digits, spaces, +, - and () only.';
        }
        if (mb_strlen($address) > 200) {
            $errors['contact_address'] = 'Address is too long (max 200 chars).';
        }
        if ($notify !== '' && !filter_var($notify, FILTER_VALIDATE_EMAIL)) {
            $errors['lead_notify_email'] = 'Enter a valid email address.';
        }

        // Map embed: accept either the full <iframe ...> HTML (extract src) or just the URL.
        $mapSrc = '';
        if ($mapInput !== '') {
            if (preg_match('#\ssrc="([^"]+)"#i', $mapInput, $m)) {
                $mapSrc = $m[1];
            } elseif (preg_match('#^https?://#i', $mapInput)) {
                $mapSrc = $mapInput;
            }
            $allowedHosts = ['google.com', 'www.google.com', 'maps.google.com', 'www.openstreetmap.org', 'openstreetmap.org'];
            $host = parse_url($mapSrc, PHP_URL_HOST) ?: '';
            if ($mapSrc === '' || !in_array(strtolower($host), $allowedHosts, true)) {
                $errors['contact_map_embed'] = 'Paste a Google Maps or OpenStreetMap embed (iframe or URL).';
            }
        }

        if (!$errors) {
            setting_set('contact_phone',      $phone);
            setting_set('contact_address',    $address);
            setting_set('lead_notify_email',  $notify);
            setting_set('contact_map_embed',  $mapSrc);
            flash('success', 'Contact info saved.');
            $__rt = preg_replace('/[^a-z0-9_-]/i', '', $_POST['return_tab'] ?? '');
            header('Location: ' . $admin_url . 'profile.php' . ($__rt ? '#' . $__rt : '')); exit;
        }
    }

    if ($action === 'seo') {
        $ga    = trim($_POST['ga4_measurement_id']      ?? '');
        $gsv   = trim($_POST['google_site_verification'] ?? '');
        $bsv   = trim($_POST['bing_site_verification']   ?? '');

        // Be forgiving: if the admin pastes the full <meta> tag (very common
        // when copying from Search Console / Bing), extract the content value.
        $extract = function ($v) {
            if (preg_match('#content\s*=\s*"([^"]+)"#i', $v, $m)) return trim($m[1]);
            if (preg_match("#content\s*=\s*'([^']+)'#i", $v, $m)) return trim($m[1]);
            return trim($v);
        };
        $gsv = $extract($gsv);
        $bsv = $extract($bsv);

        if ($ga !== '' && !preg_match('/^G-[A-Z0-9]{4,}$/i', $ga)) {
            $errors['ga4_measurement_id'] = 'Use a GA4 Measurement ID (e.g. G-ABC1234567).';
        }
        if (mb_strlen($gsv) > 190) $errors['google_site_verification'] = 'Token too long.';
        if (mb_strlen($bsv) > 190) $errors['bing_site_verification']   = 'Token too long.';

        if (!$errors) {
            setting_set('ga4_measurement_id',       $ga);
            setting_set('google_site_verification', $gsv);
            setting_set('bing_site_verification',   $bsv);
            flash('success', 'Analytics & SEO saved.');
            $__rt = preg_replace('/[^a-z0-9_-]/i', '', $_POST['return_tab'] ?? '');
            header('Location: ' . $admin_url . 'profile.php' . ($__rt ? '#' . $__rt : '')); exit;
        }
    }

    // Any section that reached here without redirecting means validation failed.
    // Stash the errors and 303 back so reload doesn't re-submit.
    if ($errors) form_state_abort($errors);
}

$logoPath    = setting('logo_path', 'assets/images/logo-2.png');
$faviconPath = setting('favicon_path', '');
$fb         = setting('social_facebook', '');
$ig         = setting('social_instagram', '');
$tw         = setting('social_twitter', '');
$yt         = setting('social_youtube', '');
$cPhone     = setting('contact_phone',   '');
$cAddress   = setting('contact_address', '');
$cNotify    = setting('lead_notify_email', '');
$cMapEmbed  = setting('contact_map_embed', '');
$gaId       = setting('ga4_measurement_id',       '');
$gsvToken   = setting('google_site_verification', '');
$bsvToken   = setting('bing_site_verification',   '');

$page_title = 'Settings';
$active     = 'profile';
include __DIR__ . '/inc/layout_head.php';
?>

<?php
$__initialTab = preg_replace('/[^a-z0-9_-]/i', '', $_GET['tab'] ?? '') ?: 'account';
$__accountHasErr  = array_intersect_key($errors, array_flip(['name','email']));
$__passwordHasErr = array_intersect_key($errors, array_flip(['current_password','new_password','confirm_password']));
$__logoHasErr     = isset($errors['logo']);
$__faviconHasErr  = isset($errors['favicon']);
$__contactHasErr  = array_intersect_key($errors, array_flip(['contact_phone','contact_address','lead_notify_email','contact_map_embed']));
$__seoHasErr      = array_intersect_key($errors, array_flip(['ga4_measurement_id','google_site_verification','bing_site_verification']));
$__socialHasErr   = array_intersect_key($errors, array_flip(['social_facebook','social_instagram','social_twitter','social_youtube']));
if ($__accountHasErr)       $__initialTab = 'account';
elseif ($__passwordHasErr)  $__initialTab = 'password';
elseif ($__logoHasErr)      $__initialTab = 'logo';
elseif ($__faviconHasErr)   $__initialTab = 'favicon';
elseif ($__contactHasErr)   $__initialTab = 'contact';
elseif ($__seoHasErr)       $__initialTab = 'seo';
elseif ($__socialHasErr)    $__initialTab = 'social';
?>

<div class="tabs" data-initial-tab="<?= e($__initialTab) ?>">
    <div class="tabs__nav" role="tablist">
        <button type="button" class="tabs__btn" data-tab="account"><i class="fa-solid fa-user"></i> Account</button>
        <button type="button" class="tabs__btn" data-tab="password"><i class="fa-solid fa-key"></i> Password</button>
        <button type="button" class="tabs__btn" data-tab="logo"><i class="fa-solid fa-image"></i> Logo</button>
        <button type="button" class="tabs__btn" data-tab="favicon"><i class="fa-solid fa-star"></i> Favicon</button>
        <button type="button" class="tabs__btn" data-tab="contact"><i class="fa-solid fa-address-card"></i> Contact</button>
        <button type="button" class="tabs__btn" data-tab="seo"><i class="fa-solid fa-chart-line"></i> SEO</button>
        <button type="button" class="tabs__btn" data-tab="social"><i class="fa-solid fa-share-nodes"></i> Social</button>
        <button type="button" class="tabs__btn" data-tab="security"><i class="fa-solid fa-shield-halved"></i> Security</button>
    </div>

    <div class="tabs__panel" data-panel="account">
    <div class="card">
        <div class="card-head"><h3>Account</h3></div>
        <div class="card-body">
            <?php foreach (['name','email'] as $k) if (isset($errors[$k])): ?><div class="alert error"><?= e($errors[$k]) ?></div><?php endif; ?>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="profile">
                <input type="hidden" name="return_tab" value="account">
                <div class="field" style="margin-bottom:14px">
                    <label>Name</label>
                    <input type="text" name="name" value="<?= e($admin['name']) ?>" required>
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= e($admin['email']) ?>" required>
                </div>
                <button class="btn" type="submit"><i class="fa-solid fa-save"></i> Update</button>
            </form>
        </div>
    </div>
    </div><!-- /account -->

    <div class="tabs__panel" data-panel="password">
    <div class="card">
        <div class="card-head"><h3>Change Password</h3></div>
        <div class="card-body">
            <?php foreach (['current_password','new_password','confirm_password'] as $k) if (isset($errors[$k])): ?><div class="alert error"><?= e($errors[$k]) ?></div><?php endif; ?>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="password">
                <input type="hidden" name="return_tab" value="password">
                <div class="field" style="margin-bottom:14px">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required autocomplete="current-password">
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label>New Password</label>
                    <input type="password" name="new_password" required autocomplete="new-password">
                    <span class="hint">Minimum 8 characters.</span>
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required autocomplete="new-password">
                </div>
                <button class="btn" type="submit"><i class="fa-solid fa-key"></i> Change Password</button>
            </form>
        </div>
    </div>
    </div><!-- /password -->

    <div class="tabs__panel" data-panel="logo">
    <div class="card">
        <div class="card-head"><h3>Site Logo</h3></div>
        <div class="card-body">
            <?php if (isset($errors['logo'])): ?><div class="alert error"><?= e($errors['logo']) ?></div><?php endif; ?>
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:14px;flex-wrap:wrap">
                <div style="background:#f5f5f5;border:1px solid #ececec;border-radius:6px;padding:10px;min-width:140px;display:flex;align-items:center;justify-content:center;min-height:70px">
                    <img src="<?= e(asset_url($logoPath)) ?>" alt="Current logo" style="max-width:140px;max-height:60px;object-fit:contain">
                </div>
                <div class="hint" style="flex:1;min-width:200px">
                    This logo appears in the website header, footer, mobile menu, admin sidebar, and login page. It keeps the size defined by the existing CSS — the layout stays intact.
                </div>
            </div>
            <form method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="branding">
                <input type="hidden" name="return_tab" value="logo">
                <div class="field" style="margin-bottom:14px">
                    <label>Upload new logo</label>
                    <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/gif">
                    <span class="hint">PNG with transparency recommended. Max 8 MB.</span>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <button class="btn" type="submit"><i class="fa-solid fa-upload"></i> Save Logo</button>
                    <?php if (strpos($logoPath, 'assets/images/site/') === 0): ?>
                        <button class="btn secondary" type="submit" name="remove_logo" value="1"
                                onclick="return confirm('Reset logo to the default?');">
                            <i class="fa-solid fa-rotate-left"></i> Reset to default
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    </div><!-- /logo -->

    <div class="tabs__panel" data-panel="favicon">
    <div class="card">
        <div class="card-head"><h3>Favicon / App Icon</h3></div>
        <div class="card-body">
            <?php if (isset($errors['favicon'])): ?><div class="alert error"><?= e($errors['favicon']) ?></div><?php endif; ?>
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:14px;flex-wrap:wrap">
                <div style="background:#f5f5f5;border:1px solid #ececec;border-radius:6px;padding:10px;width:90px;height:90px;display:grid;place-items:center;">
                    <?php $__favPreview = $faviconPath ?: 'assets/images/site/apple-touch-icon.png'; ?>
                    <img src="<?= e(asset_url($__favPreview)) ?>" alt="Current favicon" style="max-width:70px;max-height:70px;object-fit:contain;border-radius:8px;">
                </div>
                <div class="hint" style="flex:1;min-width:200px">
                    Used as the browser tab icon, home-screen app icon (iOS/Android), and inside <code>manifest.webmanifest</code>.
                    Upload a <strong>square image</strong> (ideally 512×512) — PNG or WebP. If left empty, the auto-generated "SF" icon is used.
                </div>
            </div>
            <form method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="favicon">
                <input type="hidden" name="return_tab" value="favicon">
                <div class="field" style="margin-bottom:14px">
                    <label>Upload new favicon</label>
                    <input type="file" name="favicon" accept="image/png,image/jpeg,image/webp">
                    <span class="hint">Square PNG recommended. Used for the tab icon + PWA home-screen icon.</span>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <button class="btn" type="submit"><i class="fa-solid fa-upload"></i> Save Favicon</button>
                    <?php if ($faviconPath): ?>
                        <button class="btn secondary" type="submit" name="remove_favicon" value="1"
                                onclick="return confirm('Reset to the default favicon?');">
                            <i class="fa-solid fa-rotate-left"></i> Reset to default
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    </div><!-- /favicon -->

    <div class="tabs__panel" data-panel="contact">
    <div class="card">
        <div class="card-head"><h3>Contact Info</h3></div>
        <div class="card-body">
            <?php foreach (['contact_phone','contact_address','lead_notify_email'] as $k) if (isset($errors[$k])): ?>
                <div class="alert error"><?= e($errors[$k]) ?></div>
            <?php endif; ?>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="contact">
                <input type="hidden" name="return_tab" value="contact">
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-solid fa-phone"></i> Phone Number</label>
                    <input type="text" name="contact_phone" value="<?= e($cPhone) ?>" placeholder="+1-555-123-4567">
                    <span class="hint">Shows in the site header top bar, contact page, home and service pages.</span>
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-solid fa-location-dot"></i> Address / Location</label>
                    <input type="text" name="contact_address" value="<?= e($cAddress) ?>" placeholder="DFW Area, Texas">
                    <span class="hint">Shows in the footer contact blocks and on the contact page.</span>
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-solid fa-envelope"></i> Lead Notification Email</label>
                    <input type="email" name="lead_notify_email" value="<?= e($cNotify) ?>" placeholder="leads@yourcompany.com">
                    <span class="hint">New contact-form submissions are emailed here. Leave blank to use the site's default address.</span>
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-solid fa-map-location-dot"></i> Map Embed (Google Maps / OpenStreetMap)</label>
                    <?php if (isset($errors['contact_map_embed'])): ?>
                        <div class="alert error" style="margin-bottom:10px"><?= e($errors['contact_map_embed']) ?></div>
                    <?php endif; ?>
                    <textarea name="contact_map_embed" rows="3" placeholder='Paste the full &lt;iframe src="..."&gt; from Google Maps → Share → Embed a map'><?= e($cMapEmbed) ?></textarea>
                    <span class="hint">
                        Open <a href="https://www.google.com/maps" target="_blank" rel="noopener">Google Maps</a>, search your location,
                        click <strong>Share</strong> → <strong>Embed a map</strong>, and paste the whole iframe snippet (or just the <code>src</code> URL) here.
                        The contact page map will update automatically. Leave blank to hide the map section.
                    </span>
                    <?php if ($cMapEmbed): ?>
                        <div style="margin-top:10px;border:1px solid #ece5d6;border-radius:10px;overflow:hidden;aspect-ratio:16/6;background:#f8f4eb;">
                            <iframe src="<?= e($cMapEmbed) ?>" style="width:100%;height:100%;border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    <?php endif; ?>
                </div>
                <button class="btn" type="submit"><i class="fa-solid fa-save"></i> Save Contact Info</button>
            </form>
        </div>
    </div>
    </div><!-- /contact -->

    <div class="tabs__panel" data-panel="seo">
    <div class="card">
        <div class="card-head"><h3>SEO &amp; Analytics</h3></div>
        <div class="card-body">
            <?php foreach (['ga4_measurement_id','google_site_verification','bing_site_verification'] as $k) if (isset($errors[$k])): ?>
                <div class="alert error"><?= e($errors[$k]) ?></div>
            <?php endif; ?>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="seo">
                <input type="hidden" name="return_tab" value="seo">
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-solid fa-chart-line"></i> Google Analytics 4 ID</label>
                    <input type="text" name="ga4_measurement_id" value="<?= e($gaId) ?>" placeholder="G-XXXXXXXXXX">
                    <span class="hint">Paste your GA4 <em>Measurement ID</em> (starts with <code>G-</code>). Leave blank to disable tracking.</span>
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-brands fa-google"></i> Google Search Console Verification</label>
                    <input type="text" name="google_site_verification" value="<?= e($gsvToken) ?>" placeholder="Token from the HTML-tag verification method">
                    <span class="hint">Paste only the <code>content</code> value from the <code>&lt;meta&gt;</code> tag Google provides.</span>
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-brands fa-microsoft"></i> Bing Webmaster Verification</label>
                    <input type="text" name="bing_site_verification" value="<?= e($bsvToken) ?>" placeholder="Token from the HTML-tag verification method">
                    <span class="hint">Optional. Paste only the <code>content</code> value from Bing's <code>&lt;meta&gt;</code> tag.</span>
                </div>
                <button class="btn" type="submit"><i class="fa-solid fa-save"></i> Save Analytics &amp; SEO</button>
            </form>
        </div>
    </div>
    </div><!-- /seo -->

    <div class="tabs__panel" data-panel="social">
    <div class="card">
        <div class="card-head"><h3>Social Media</h3></div>
        <div class="card-body">
            <?php foreach (['social_facebook','social_instagram','social_twitter','social_youtube'] as $k) if (isset($errors[$k])): ?>
                <div class="alert error"><?= e(ucfirst(str_replace('social_','',$k))) ?>: <?= e($errors[$k]) ?></div>
            <?php endif; ?>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="socials">
                <input type="hidden" name="return_tab" value="social">
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-brands fa-facebook-f"></i> Facebook URL</label>
                    <input type="url" name="social_facebook" value="<?= e($fb) ?>" placeholder="https://facebook.com/yourpage">
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-brands fa-instagram"></i> Instagram URL</label>
                    <input type="url" name="social_instagram" value="<?= e($ig) ?>" placeholder="https://instagram.com/yourpage">
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-brands fa-twitter"></i> Twitter URL</label>
                    <input type="url" name="social_twitter" value="<?= e($tw) ?>" placeholder="https://twitter.com/yourpage">
                </div>
                <div class="field" style="margin-bottom:14px">
                    <label><i class="fa-brands fa-youtube"></i> YouTube URL</label>
                    <input type="url" name="social_youtube" value="<?= e($yt) ?>" placeholder="https://youtube.com/@yourchannel">
                </div>
                <span class="hint" style="display:block;margin-bottom:12px">Leave blank to hide a social icon in the footer. URLs must start with http:// or https://</span>
                <button class="btn" type="submit"><i class="fa-solid fa-save"></i> Save Socials</button>
            </form>
        </div>
    </div>
    </div><!-- /social -->

    <div class="tabs__panel" data-panel="security">
    <div class="card" id="security">
        <div class="card-head"><h3><i class="fa-solid fa-shield-halved"></i> Security · Recent Activity</h3></div>
        <div class="card-body">
            <?php
            $attempts = [];
            try {
                $stmt = $pdo->prepare(
                    'SELECT ip, username, user_agent, success, reason, attempted_at
                     FROM admin_login_attempts
                     ORDER BY id DESC LIMIT 3'
                );
                $stmt->execute();
                $attempts = $stmt->fetchAll();
            } catch (Throwable $e) { $attempts = []; }
            ?>
            <p class="hint" style="margin:0 0 14px">The last 3 sign-in attempts on this admin panel. Review this list if something looks off.</p>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr><th>When</th><th>Result</th><th>Email</th><th>IP</th><th>Reason</th></tr>
                    </thead>
                    <tbody>
                    <?php if (!$attempts): ?>
                        <tr><td colspan="5" class="empty-row">No sign-in attempts recorded yet.</td></tr>
                    <?php else: foreach ($attempts as $a): ?>
                        <tr>
                            <td><?= e(pretty_date($a['attempted_at'], 'M d, Y H:i')) ?></td>
                            <td>
                                <?php if ((int)$a['success'] === 1): ?>
                                    <span class="badge published">Success</span>
                                <?php else: ?>
                                    <span class="badge draft">Failed</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($a['username'] ?: '—') ?></td>
                            <td><code style="font-size:12px"><?= e($a['ip']) ?></code></td>
                            <td class="small" style="color:var(--admin-muted)"><?= e($a['reason'] ?: '—') ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div><!-- /security -->
</div>

<script>
(function () {
    var tabs = document.querySelector('.tabs');
    if (!tabs) return;
    var btns = tabs.querySelectorAll('.tabs__btn');
    var panels = tabs.querySelectorAll('.tabs__panel');
    function activate(name) {
        btns.forEach(function (b) { b.classList.toggle('is-active', b.dataset.tab === name); });
        panels.forEach(function (p) { p.classList.toggle('is-active', p.dataset.panel === name); });
        try { history.replaceState(null, '', '#' + name); } catch (e) {}
    }
    btns.forEach(function (b) {
        b.addEventListener('click', function () { activate(b.dataset.tab); });
    });
    var hash = (location.hash || '').replace('#', '');
    var initial = hash || tabs.dataset.initialTab || 'account';
    if (!tabs.querySelector('[data-panel="' + initial + '"]')) initial = 'account';
    activate(initial);
})();
</script>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
