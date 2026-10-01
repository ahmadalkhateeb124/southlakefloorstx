<?php
// Public review submission handler.
// Receives the /leave-review form, validates + filters, and writes to
// `testimonials` with is_published = 0 so an admin must approve before
// the review appears on /reviews.

if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
header_remove('Pragma');
header_remove('Expires');

$site = rtrim($base_url ?? '/', '/') . '/';

$goBack = function ($qs) use ($site) {
    $sep = (strpos($qs, '?') === 0) ? '' : '?';
    header('Location: ' . $site . 'leave-review' . $sep . ltrim($qs, '?&'));
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $goBack('');
}

$honeypot = trim((string)($_POST['website'] ?? ''));
$formTs   = (int)($_POST['form_ts'] ?? 0);

// Bot trap: hidden honeypot field — humans never see it.
if ($honeypot !== '') {
    // Pretend success so bots don't retry.
    $goBack('submitted=1');
}
// Min fill time: humans take >2 seconds to read + write a review.
if ($formTs && (time() - $formTs) < 4) {
    $goBack('submitted=1');
}
// Stale form (older than 6 hours).
if ($formTs && (time() - $formTs) > 21600) {
    $goBack('error=' . urlencode('This form expired. Please reload and try again.'));
}

// CSRF
if (function_exists('csrf_check') && !csrf_check()) {
    $goBack('error=' . urlencode('Security check failed. Please reload the page and try again.'));
}

// Rate limit: max 2 review submissions per IP per hour.
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
try {
    if (!empty($pdo) && $ip !== '') {
        $rl = $pdo->prepare("SELECT COUNT(*) FROM testimonials WHERE created_at >= (NOW() - INTERVAL 1 HOUR) AND quote LIKE :ipmark");
        $rl->execute([':ipmark' => '%[ip:' . $ip . ']%']);
        if ((int)$rl->fetchColumn() >= 2) {
            $goBack('error=' . urlencode('Too many submissions. Please wait an hour before submitting another review.'));
        }
    }
} catch (Throwable $e) { /* table missing — skip */ }

// ----- Collect + validate -----------------------------------------
$rating       = (int)($_POST['rating'] ?? 0);
$name         = trim((string)($_POST['name'] ?? ''));
$location     = trim((string)($_POST['location'] ?? ''));
$email        = trim((string)($_POST['email'] ?? ''));
$service      = trim((string)($_POST['service'] ?? ''));
$projectMonth = trim((string)($_POST['project_month'] ?? ''));
$quote        = trim((string)($_POST['quote'] ?? ''));

$errors = [];
if ($rating < 1 || $rating > 5)                         $errors[] = 'Please pick a rating.';
if ($name === '' || mb_strlen($name) > 100)             $errors[] = 'A valid name is required.';
if ($location === '' || mb_strlen($location) > 100)     $errors[] = 'Your city is required.';
if ($service === '' || mb_strlen($service) > 100)       $errors[] = 'Please pick the service we provided.';
if ($projectMonth === '' || !preg_match('/^\d{4}-\d{2}$/', $projectMonth))
                                                         $errors[] = 'Please pick the month our crew was at your home.';
if ($quote === '' || mb_strlen($quote) < 30)            $errors[] = 'Please write at least a couple of sentences (30+ characters).';
if (mb_strlen($quote) > 1500)                           $errors[] = 'Review is too long (1500-character max).';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'If you provide an email it must be valid.';

if ($errors) {
    $goBack('error=' . urlencode(implode(' ', $errors)));
}

// Convert YYYY-MM → first of that month for the date column.
$reviewDate = $projectMonth . '-01';

// Stash IP + email at the END of the quote (admin-only — not shown publicly).
// We do strip this on display in /reviews — only the body before "[ip:" goes live.
$privateMeta = ' [ip:' . $ip . '][email:' . ($email ?: 'none') . '][submitted:' . date('c') . ']';

try {
    $stmt = $pdo->prepare(
        "INSERT INTO testimonials (name, location, rating, quote, service, review_date, sort_order, is_published)
         VALUES (:n, :l, :r, :q, :s, :d, 999, 0)"
    );
    $stmt->execute([
        ':n' => $name,
        ':l' => $location,
        ':r' => $rating,
        ':q' => $quote . $privateMeta,
        ':s' => $service,
        ':d' => $reviewDate,
    ]);
} catch (Throwable $e) {
    error_log('Review save failed: ' . $e->getMessage());
    $goBack('error=' . urlencode('Something went wrong saving your review. Please try again or call us directly.'));
}

// Notify the admin so they can moderate.
$notifyTo = function_exists('setting') ? (setting('lead_notify_email', '') ?: setting('contact_email', '')) : '';
if (!$notifyTo) $notifyTo = 'southlakefloorstx@gmail.com';

require_once __DIR__ . '/../inc/mailer.php';
$esc = fn ($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$subject = 'New review pending moderation: ' . $rating . '★ from ' . $name;
$bodyHtml =
    '<div style="font-family:Poppins,Arial,sans-serif;max-width:600px;margin:0 auto;background:#fff;">'
  . '<div style="background:linear-gradient(135deg,#0d0d0d 0%,#1a0f02 100%);padding:22px 26px;color:#fff;">'
  . '<div style="font-size:11px;letter-spacing:2px;color:#b28333;text-transform:uppercase;">Review · pending moderation</div>'
  . '<div style="font-size:20px;font-weight:700;margin-top:4px;">' . str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) . '</div>'
  . '<div style="font-size:13px;color:rgba(255,255,255,.7);margin-top:2px;">' . $esc(date('l, M d, Y · g:i A')) . '</div>'
  . '</div>'
  . '<table style="width:100%;border-collapse:collapse;font-size:14px;">'
  . '<tr><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;width:120px;color:#6a6a6a;font-weight:600;">From</td><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;"><strong>' . $esc($name) . '</strong> · ' . $esc($location) . '</td></tr>'
  . '<tr><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">Service</td><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;">' . $esc($service) . '</td></tr>'
  . '<tr><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">Project month</td><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;">' . $esc(date('F Y', strtotime($reviewDate))) . '</td></tr>'
  . ($email ? '<tr><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">Email</td><td style="padding:12px 26px;border-bottom:1px solid #f0e5cc;"><a href="mailto:' . $esc($email) . '" style="color:#b28333;">' . $esc($email) . '</a></td></tr>' : '')
  . '<tr><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;color:#6a6a6a;font-weight:600;">IP</td><td style="padding:12px 26px;background:#fffdf9;border-bottom:1px solid #f0e5cc;font-family:monospace;font-size:12.5px;">' . $esc($ip) . '</td></tr>'
  . '<tr><td style="padding:12px 26px;color:#6a6a6a;font-weight:600;" valign="top">Review</td><td style="padding:12px 26px;line-height:1.55;white-space:pre-wrap;">' . $esc($quote) . '</td></tr>'
  . '</table>'
  . '<div style="padding:16px 26px;background:#fff5e3;font-size:13px;color:#6a4f16;">'
  . '<a href="' . $esc(rtrim($base_url ?? '/', '/') . '/admin/testimonials.php') . '" style="color:#b28333;font-weight:600;">→ Open admin to approve or reject</a>'
  . '</div></div>';

send_mail($notifyTo, $subject, $bodyHtml, [
    'reply_to' => $email ?: null,
]);

$goBack('submitted=1');
