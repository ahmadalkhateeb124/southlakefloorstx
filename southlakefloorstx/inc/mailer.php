<?php
/**
 * Mail helper — PHPMailer with SMTP when configured, graceful mail() fallback.
 *
 * Configure in .env (values are optional — without SMTP_* the helper falls
 * back to PHP's native mail()):
 *
 *   MAIL_FROM_EMAIL=no-reply@southlakefloorstx.com
 *   MAIL_FROM_NAME="Southlake Floors TX"
 *   SMTP_HOST=smtp.hostinger.com
 *   SMTP_PORT=465
 *   SMTP_USER=no-reply@southlakefloorstx.com
 *   SMTP_PASS=xxxxxxxxx
 *   SMTP_SECURE=ssl        ; ssl (port 465) or tls (port 587)
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';

if (!function_exists('env')) {
    // Tolerate loading order — env() is normally defined in inc/env.php
    function env($key, $default = null) {
        $v = getenv($key);
        return ($v === false || $v === '') ? $default : $v;
    }
}

if (!function_exists('default_from_address')) {
    function default_from_address(): string {
        $cfg = env('MAIL_FROM_EMAIL');
        if ($cfg) return $cfg;
        $host = $_SERVER['HTTP_HOST'] ?? 'southlakefloors.com';
        $host = preg_replace('/:\d+$/', '', $host);
        $host = preg_replace('/^www\./', '', $host);
        return 'no-reply@' . $host;
    }
}

/**
 * Send an email.
 *
 * @param string|array $to       Recipient email, or [email => name]
 * @param string       $subject
 * @param string       $bodyHtml HTML body (we also generate a plain-text alt)
 * @param array        $opts     reply_to, cc, bcc, from_email, from_name, attachments
 * @return array { sent: bool, transport: 'smtp'|'mail', error: ?string }
 */
function send_mail($to, string $subject, string $bodyHtml, array $opts = []): array {
    $fromEmail = $opts['from_email'] ?? env('MAIL_FROM_EMAIL') ?: default_from_address();
    $fromName  = $opts['from_name']  ?? env('MAIL_FROM_NAME', 'Southlake Floors TX');
    $replyTo   = $opts['reply_to']   ?? null;

    $smtpHost  = env('SMTP_HOST');
    $useSmtp   = !empty($smtpHost);

    $plain = trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $bodyHtml))));

    $mail = new PHPMailer(true);
    try {
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        if ($useSmtp) {
            $mail->isSMTP();
            $mail->Host       = $smtpHost;
            $mail->Port       = (int) (env('SMTP_PORT', 465));
            $mail->SMTPAuth   = true;
            $mail->Username   = env('SMTP_USER', '');
            $mail->Password   = env('SMTP_PASS', '');
            $secure           = strtolower(env('SMTP_SECURE', 'ssl'));
            $mail->SMTPSecure = ($secure === 'tls')
                ? PHPMailer::ENCRYPTION_STARTTLS
                : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Timeout    = 10;
            // $mail->SMTPDebug = 2; // enable for debug only
        } else {
            $mail->isMail();
        }

        $mail->setFrom($fromEmail, $fromName);
        foreach (normalize_recipients($to) as [$email, $name]) {
            $mail->addAddress($email, (string) $name);
        }
        if ($replyTo) {
            foreach (normalize_recipients($replyTo) as [$email, $name]) {
                $mail->addReplyTo($email, (string) $name);
            }
        }
        foreach (normalize_recipients($opts['cc']  ?? []) as [$e, $n]) $mail->addCC($e, (string)$n);
        foreach (normalize_recipients($opts['bcc'] ?? []) as [$e, $n]) $mail->addBCC($e, (string)$n);

        foreach ((array) ($opts['attachments'] ?? []) as $att) {
            if (is_string($att) && is_file($att)) $mail->addAttachment($att);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyHtml;
        $mail->AltBody = $plain;

        $mail->send();
        return ['sent' => true, 'transport' => $useSmtp ? 'smtp' : 'mail', 'error' => null];

    } catch (PHPMailerException $e) {
        return ['sent' => false, 'transport' => $useSmtp ? 'smtp' : 'mail', 'error' => $mail->ErrorInfo ?: $e->getMessage()];
    } catch (Throwable $e) {
        return ['sent' => false, 'transport' => $useSmtp ? 'smtp' : 'mail', 'error' => $e->getMessage()];
    }
}

function normalize_recipients($input): array {
    if (empty($input)) return [];
    $out = [];
    if (is_string($input)) {
        $out[] = [$input, ''];
    } elseif (is_array($input)) {
        foreach ($input as $k => $v) {
            if (is_int($k)) $out[] = [trim((string)$v), ''];
            else            $out[] = [trim((string)$k), trim((string)$v)];
        }
    }
    return array_filter($out, fn($p) => filter_var($p[0], FILTER_VALIDATE_EMAIL));
}
