<?php
// ---------------------------------------------------------------------
// Lead handler — receives the public contact form (from /home, /contact,
// /flooringservices, /services/*, /clients) and:
//   - Verifies CSRF token, honeypot, min fill time.
//   - Enforces per-IP rate limit (max 3 submissions in 10 min).
//   - Persists to `leads`.
//   - Sends a notification email to the admin-configured address.
// ---------------------------------------------------------------------

$source      = trim($_POST['source']       ?? 'contact');
$firstName   = trim($_POST['username']     ?? '');
$lastName    = trim($_POST['lastname']     ?? '');
$phone       = trim($_POST['phone']        ?? '');
$email       = trim($_POST['email']        ?? '');
$location    = trim($_POST['location']     ?? '');
$message     = trim($_POST['message']      ?? '');
$projectType = trim($_POST['project_type'] ?? '');
$honeypot    = trim($_POST['website']      ?? '');
$formTs      = (int)($_POST['form_ts']     ?? 0);

// If this is the ad-landing form, prepend the project type onto the message
// so it's visible in the lead email & DB without changing the leads schema.
if ($projectType !== '') {
    $message = 'Project type: ' . $projectType . ($message !== '' ? "\n\n" . $message : '');
}

$redirectBase = $base_url ?? '/';
$allowedSources = ['home', 'contact', 'popup', 'footer', 'flooringservices', 'service-detail', 'clients', 'ad-landing'];
$backMap = [
    'home'             => '',
    'contact'          => 'contact',
    'flooringservices' => 'flooringservices',
    'service-detail'   => 'flooringservices',
    'clients'          => 'clients',
    'popup'            => '',
    'footer'           => '',
    'ad-landing'       => 'free-quote',
];
$backPage = $backMap[$source] ?? 'contact';

// Optional explicit redirect target from the form (whitelist-checked).
$__rt = trim((string)($_POST['redirect_to'] ?? ''));
if ($__rt !== '' && preg_match('#^[a-z0-9_/-]+(\?[a-z0-9_=&-]*)?$#i', $__rt)) {
    $backPage = $__rt;
}

/** Redirect helper — always lands on a real page with a friendly flag. */
$goBack = function ($qs) use ($redirectBase, $backPage) {
    // If $backPage already contains a query string, append; otherwise prefix '?'.
    $sep = (strpos($backPage, '?') !== false) ? '&' : '?';
    header('Location: ' . $redirectBase . $backPage . $sep . ltrim($qs, '?&'));
    exit;
};

// ----- Spam / bot traps ----------------------------------------------
// 1) Honeypot: hidden "website" field must stay empty.
if ($honeypot !== '') {
    // Pretend success so bots don't retry.
    $goBack('sent=1');
}
// 2) Min fill time: humans take at least ~2s; bots POST instantly.
if ($formTs && (time() - $formTs) < 2) {
    $goBack('sent=1');
}
// 3) Stale forms (older than 6 hours) are rejected.
if ($formTs && (time() - $formTs) > 21600) {
    $goBack('error=' . urlencode('This form expired. Please reload the page and try again.'));
}

// ----- CSRF -----------------------------------------------------------
if (function_exists('csrf_check') && !csrf_check()) {
    $goBack('error=' . urlencode('Security check failed. Please reload the page and try again.'));
}

// ----- Rate limit (per IP, session) ----------------------------------
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
// DB-backed: max 3 leads per IP in the last 10 minutes.
try {
    if (!empty($pdo) && $ip !== '') {
        $rl = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE ip_address = :ip AND created_at >= (NOW() - INTERVAL 10 MINUTE)");
        $rl->execute([':ip' => $ip]);
        $recent = (int)$rl->fetchColumn();
        if ($recent >= 3) {
            $goBack('error=' . urlencode('Too many requests. Please wait a few minutes and try again.'));
        }
    }
} catch (Throwable $e) { /* table missing — skip */ }

// Session-backed fallback: at most 1 submission per 20 seconds per browser.
$nowT = time();
$lastT = (int)($_SESSION['lead_last_ts'] ?? 0);
if ($nowT - $lastT < 20) {
    $goBack('error=' . urlencode('Please wait a moment before sending another message.'));
}

// ----- Validation -----------------------------------------------------
$errors = [];
if ($firstName === '')                              $errors[] = 'First name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'A valid email is required.';
if (mb_strlen($firstName) > 100)                    $errors[] = 'First name too long.';
if (mb_strlen($lastName)  > 100)                    $errors[] = 'Last name too long.';
if (mb_strlen($phone)     > 40)                     $errors[] = 'Phone too long.';
if (mb_strlen($email)     > 190)                    $errors[] = 'Email too long.';
if (mb_strlen($location)  > 200)                    $errors[] = 'Location too long.';
if (mb_strlen($message)   > 5000)                   $errors[] = 'Message too long.';

if ($errors) {
    $qs = http_build_query([
        'error'    => implode(' ', $errors),
        'username' => $firstName,
        'lastname' => $lastName,
        'phone'    => $phone,
        'email'    => $email,
        'location' => $location,
    ]);
    $goBack($qs);
}

// ----- Persist the lead ----------------------------------------------
try {
    if (!empty($pdo)) {
        $stmt = $pdo->prepare("INSERT INTO leads (first_name, last_name, phone, email, location, message, source, ip_address, status) VALUES (:fn, :ln, :ph, :em, :lo, :ms, :src, :ip, 'new')");
        $stmt->execute([
            ':fn'  => $firstName,
            ':ln'  => $lastName,
            ':ph'  => $phone,
            ':em'  => $email,
            ':lo'  => $location,
            ':ms'  => $message,
            ':src' => in_array($source, $allowedSources, true) ? $source : 'contact',
            ':ip'  => $ip ?: null,
        ]);
    }
} catch (Throwable $e) {
    error_log('Lead save failed: ' . $e->getMessage());
    $goBack('error=' . urlencode('Something went wrong. Please try again or call us directly.'));
}

$_SESSION['lead_last_ts'] = $nowT;

// ----- Notification email --------------------------------------------
// Destination: env override > settings(lead_notify_email) > settings(contact_email) > hardcoded fallback.
$envNotify = function_exists('env') ? env('LEAD_NOTIFY_EMAIL', '') : '';
$to = $envNotify
    ?: (function_exists('setting') ? (setting('lead_notify_email', '') ?: setting('contact_email', '')) : '')
    ?: 'southlakefloorstx@gmail.com';

require_once __DIR__ . '/../inc/mailer.php';

$subject = 'New lead (' . $source . '): ' . $firstName . ' ' . $lastName;

$esc = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$bodyHtml =
    '<div style="font-family:Poppins,Arial,sans-serif;max-width:600px;margin:0 auto;background:#fff;">'
  . '<div style="background:linear-gradient(135deg,#0d0d0d 0%,#1a0f02 100%);padding:22px 26px;color:#fff;">'
  . '<div style="font-size:11px;letter-spacing:2px;color:#b28333;text-transform:uppercase;">Southlake Floors TX</div>'
  . '<div style="font-size:20px;font-weight:700;margin-top:4px;">New Lead Received</div>'
  . '<div style="font-size:13px;color:rgba(255,255,255,.7);margin-top:2px;">' . $esc(date('l, M d, Y · g:i A')) . '</div>'
  . '</div>'
  . '<table style="width:100%;border-collapse:collapse;font-size:14px;">'
  . '<tr><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;width:110px;color:#6a6a6a;font-weight:600;">Name</td><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;"><strong>' . $esc(trim("{$firstName} {$lastName}")) . '</strong></td></tr>'
  . '<tr><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">Email</td><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;"><a href="mailto:' . $esc($email) . '" style="color:#b28333;text-decoration:none;">' . $esc($email) . '</a></td></tr>'
  . ($phone    ? '<tr><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">Phone</td><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;"><a href="tel:' . $esc($phone) . '" style="color:#0d0d0d;text-decoration:none;">' . $esc($phone) . '</a></td></tr>' : '')
  . ($location ? '<tr><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">Location</td><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;">' . $esc($location) . '</td></tr>' : '')
  . '<tr><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">Source</td><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;">' . $esc($source) . '</td></tr>'
  . '<tr><td style="padding:12px 26px;color:#6a6a6a;font-weight:600;" valign="top">Message</td><td style="padding:12px 26px;white-space:pre-wrap;line-height:1.55;">' . $esc($message ?: '—') . '</td></tr>'
  . '</table>'
  . '<div style="padding:14px 26px;background:#fff5e3;font-size:12px;color:#6a4f16;">IP: ' . $esc($ip ?: '—') . '</div>'
  . '</div>';

$__mailRes = send_mail($to, $subject, $bodyHtml, [
    'reply_to' => $email ?: null,
]);
if (empty($__mailRes['sent'])) {
    // Log clearly so you can see in php error log whether SMTP/mail fired.
    error_log('[sendemail] FAILED to send lead notification to ' . $to
        . ' via ' . ($__mailRes['transport'] ?? '?')
        . ' — ' . ($__mailRes['error'] ?? 'unknown error'));
} else {
    error_log('[sendemail] sent lead notification to ' . $to . ' via ' . ($__mailRes['transport'] ?? '?'));
}

$goBack('sent=1');
