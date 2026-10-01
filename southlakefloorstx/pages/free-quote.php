<?php
// =====================================================================
// Dedicated Ad Landing Page — /free-quote
//
// Completely self-contained: emits its own full HTML document. NO main
// nav, NO footer nav, single conversion goal (form submit to sendemail).
//
// Route: /free-quote (handled in index.php with NO shared layout).
//
// Accepts URL params for ad personalization:
//   ?service=hardwood       (hardwood, lvp, tile, laminate, refinishing,
//                            granite, quartz, marble, countertops)
//   ?city=Plano             (any DFW city)
//   ?utm_source=google      (any UTM tracking — auto-captured into lead)
//   ?utm_campaign=...
//   ?utm_term=...
// =====================================================================

// ----- Read context (DKI) ---------------------------------------------
$__service = strtolower(trim((string) ($_GET['service'] ?? '')));
$__cityRaw = trim((string) ($_GET['city'] ?? ''));
$__city = $__cityRaw !== '' ? ucfirst($__cityRaw) : '';

$__serviceMap = [
    // Flooring
    'hardwood'    => ['label' => 'Hardwood Flooring',      'h' => 'Hardwood Flooring',          'cat' => 'flooring'],
    'lvp'         => ['label' => 'LVP',                    'h' => 'Luxury Vinyl Plank',         'cat' => 'flooring'],
    'vinyl'       => ['label' => 'Vinyl',                  'h' => 'Luxury Vinyl Plank',         'cat' => 'flooring'],
    'tile'        => ['label' => 'Tile',                   'h' => 'Tile &amp; Stone Flooring',  'cat' => 'flooring'],
    'laminate'    => ['label' => 'Laminate',               'h' => 'Laminate Flooring',          'cat' => 'flooring'],
    'refinishing' => ['label' => 'Refinishing',            'h' => 'Hardwood Refinishing',       'cat' => 'flooring'],
    // Countertops
    'granite'     => ['label' => 'Granite Countertops',    'h' => 'Granite Countertops',        'cat' => 'countertops'],
    'quartz'      => ['label' => 'Quartz Countertops',     'h' => 'Quartz Countertops',         'cat' => 'countertops'],
    'marble'      => ['label' => 'Marble Countertops',     'h' => 'Marble Countertops',         'cat' => 'countertops'],
    'quartzite'   => ['label' => 'Quartzite Countertops',  'h' => 'Quartzite Countertops',      'cat' => 'countertops'],
    'countertops' => ['label' => 'Granite Countertops',    'h' => 'Granite, Quartz &amp; Marble Countertops', 'cat' => 'countertops'],
];
$__svc = $__serviceMap[$__service] ?? null;
$__cat = $__svc['cat'] ?? 'flooring';
$__isCounter = $__cat === 'countertops';

// Build the dynamic headline.
$__headlinePart = $__svc ? $__svc['h'] : 'Flooring &amp; Countertops';
$__cityPart = $__city !== '' ? ' in ' . htmlspecialchars($__city, ENT_QUOTES, 'UTF-8') . ', TX' : ' in DFW';
$__headline = $__headlinePart . $__cityPart;

// ----- Submission feedback (read from query string after redirect) ---
$__sent = isset($_GET['sent']) && $_GET['sent'] === '1';
$__error = trim((string) ($_GET['error'] ?? ''));

// ----- Live data ------------------------------------------------------
$__phone = function_exists('setting') ? setting('contact_phone', '+1 (682) 306-2532') : '+1 (682) 306-2532';
$__email = function_exists('setting') ? setting('contact_email', 'southlakefloorstx@gmail.com') : 'southlakefloorstx@gmail.com';
$__telH = function_exists('tel_href') ? tel_href($__phone) : $__phone;
$__logo = function_exists('setting') ? setting('logo_path', 'assets/images/logo-2.png') : 'assets/images/logo-2.png';

$__reviews = [];
$__aggr = ['count' => 0, 'avg' => 5];
$__services = [];
if (!empty($pdo)) {
    try {
        $__reviews = $pdo->query("SELECT name, location, rating, SUBSTRING_INDEX(quote, ' [ip:', 1) AS quote, service FROM testimonials WHERE is_published = 1 ORDER BY RAND() LIMIT 3")->fetchAll();
        $__a = $pdo->query("SELECT COUNT(*) c, AVG(rating) a FROM testimonials WHERE is_published = 1")->fetch();
        if ($__a) {
            $__aggr = ['count' => (int) $__a['c'], 'avg' => round((float) $__a['a'], 1)];
        }
        $__services = $pdo->query("SELECT slug, title, short_description, featured_image FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 8")->fetchAll();
    } catch (Throwable $e) {
    }
}

// ----- Countertop slabs shown in the countertops section --------------
// Managed from /admin/inventory.php (table: inventory_slabs).
$__slabs = [];
if (!empty($pdo)) {
    try {
        $__slabs = $pdo->query("SELECT name, size, image FROM inventory_slabs WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 8")->fetchAll();
    } catch (Throwable $e) {
    }
}

$__metaTitle = $__svc
    ? $__svc['h'] . ' in ' . ($__city ?: 'DFW') . ' | Free Estimate — Southlake Floors TX'
    : 'Free Flooring &amp; Countertop Estimate' . ($__city ? ' in ' . $__city : '') . ' | Southlake Floors TX';
$__metaTitle = html_entity_decode($__metaTitle, ENT_QUOTES, 'UTF-8');

$__metaDesc = $__isCounter
    ? 'Get a free, no-obligation countertop estimate from a licensed family-owned fabricator serving DFW. Granite, quartz and marble — digital templating, fabrication and installation. Same-day quotes available.'
    : 'Get a free, no-obligation flooring estimate from a licensed family-owned contractor with 20+ years installing across DFW. Same-day quotes available.';

$__base = rtrim($base_url ?? '/', '/') . '/';
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,follow"><!-- noindex: ad LP, not for organic -->
    <title><?= htmlspecialchars($__metaTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($__metaDesc, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Preload critical -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="icon"
        href="<?= htmlspecialchars($__base, ENT_QUOTES, 'UTF-8') ?>assets/images/site/23e3625ff0bd-1776979680.png">

    <!-- ===== INSTALLERS: paste your tracking IDs here ===== -->
    <!-- Facebook Pixel (replace 0000000)
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js'); fbq('init', '0000000'); fbq('track', 'PageView');</script>
-->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18124552163"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'AW-18124552163');
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Poppins', -apple-system, sans-serif;
            color: #2a2a2a;
            background: #fff;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        img {
            max-width: 100%;
            display: block;
        }

        a {
            color: inherit;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ───── Top thin bar (logo + phone — no nav) ───── */
        .lp-top {
            background: #0d0d0d;
            color: #fff;
            padding: 12px 0;
            font-size: 13px;
        }

        .lp-top__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .lp-top__brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none;
        }

        .lp-top__brand img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .lp-top__brand-text {
            display: flex;
            flex-direction: column;
        }

        .lp-top__brand-text small {
            font-size: 9.5px;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #b28333;
            font-weight: 600;
        }

        .lp-top__brand-text strong {
            font-size: 14px;
        }

        .lp-top__phone {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-weight: 600;
            font-size: 14.5px;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(178, 131, 51, 0.18);
            border: 1px solid rgba(178, 131, 51, 0.5);
        }

        .lp-top__phone i {
            color: #f5d9a8;
        }

        .lp-top__phone:hover {
            background: rgba(178, 131, 51, 0.32);
        }

        .lp-top__phone-label {
            display: none;
        }

        /* ───── Hero ───── */
        .hero {
            background: linear-gradient(135deg, #0d0d0d 0%, #1f1f1f 100%);
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -120px;
            right: -120px;
            width: 540px;
            height: 540px;
            background: radial-gradient(closest-side, rgba(178, 131, 51, 0.28), transparent 70%);
            pointer-events: none;
        }

        .hero__grid {
            position: relative;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 50px;
            align-items: center;
            padding: 60px 0 70px;
        }

        .hero__pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(178, 131, 51, 0.18);
            color: #f5d9a8;
            border: 1px solid rgba(178, 131, 51, 0.4);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 11.5px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .hero h1 {
            color: #fff;
            margin: 0 0 16px;
            font-size: clamp(30px, 4.6vw, 48px);
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.12;
        }

        .hero h1 em {
            color: #f5d9a8;
            font-style: normal;
        }

        .hero__sub {
            color: rgba(255, 255, 255, 0.78);
            margin: 0 0 22px;
            font-size: 16.5px;
            line-height: 1.65;
        }

        .hero__bullets {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .hero__bullets li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: rgba(255, 255, 255, 0.92);
            font-size: 14.5px;
        }

        .hero__bullets li i {
            color: #b28333;
            font-size: 12px;
            margin-top: 5px;
            flex: none;
        }

        /* ───── Form card ───── */
        .form-card {
            background: #fff;
            color: #1a1a1a;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.25);
        }

        .form-card__h {
            margin: 0 0 4px;
            font-size: 22px;
            font-weight: 700;
            color: #0d0d0d;
            letter-spacing: -0.005em;
        }

        .form-card__sub {
            margin: 0 0 22px;
            font-size: 14px;
            color: #6a6a6a;
        }

        .form-card__urgency {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #166534;
            background: #dcfce7;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 18px;
            font-weight: 600;
        }

        .form-card__urgency i {
            color: #16a34a;
            font-size: 8px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.5
            }
        }

        .f-row {
            margin-bottom: 14px;
        }

        .f-row label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 6px;
        }

        .f-row input,
        .f-row select,
        .f-row textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e6e6e6;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            background: #fff;
            color: #0d0d0d;
        }

        .f-row input:focus,
        .f-row select:focus,
        .f-row textarea:focus {
            outline: none;
            border-color: #b28333;
            box-shadow: 0 0 0 3px rgba(178, 131, 51, 0.15);
        }

        .f-row textarea {
            min-height: 80px;
            resize: vertical;
        }

        .f-grid2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .honeypot {
            position: absolute;
            left: -9999px;
            width: 0;
            height: 0;
            overflow: hidden;
        }

        .f-submit {
            width: 100%;
            padding: 15px 22px;
            background: #b28333;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15.5px;
            font-weight: 800;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: background 0.15s;
            font-family: inherit;
        }

        .f-submit:hover {
            background: #95702c;
        }

        .f-note {
            margin: 14px 0 0;
            font-size: 11.5px;
            color: #8b8b8b;
            line-height: 1.55;
            text-align: center;
        }

        /* ───── Trust strip ───── */
        .trust {
            padding: 28px 0;
            background: #fff;
            border-bottom: 1px solid #ece5d6;
        }

        .trust__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 18px;
        }

        .trust__item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .trust__item i {
            width: 38px;
            height: 38px;
            background: #faf6ed;
            border-radius: 10px;
            color: #b28333;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex: none;
        }

        .trust__item strong {
            display: block;
            font-size: 13px;
            color: #0d0d0d;
            line-height: 1.2;
            font-weight: 700;
        }

        .trust__item span {
            display: block;
            font-size: 11.5px;
            color: #6a6a6a;
            line-height: 1.4;
        }

        /* ───── Sections ───── */
        .section {
            padding: 70px 0;
        }

        .section--alt {
            background: #faf6ed;
        }

        .section h2 {
            text-align: center;
            margin: 0 0 12px;
            font-size: clamp(24px, 3.2vw, 32px);
            font-weight: 800;
            color: #0d0d0d;
            letter-spacing: -0.015em;
            line-height: 1.2;
        }

        .section__sub {
            text-align: center;
            margin: 0 auto 36px;
            max-width: 620px;
            color: #6a6a6a;
            font-size: 15.5px;
        }

        /* Services grid (image cards) */
        .svc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .svc-card {
            background: #fff;
            border: 1px solid #ece5d6;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .svc-card__img {
            position: relative;
            aspect-ratio: 4/3;
            overflow: hidden;
            background: #f3eddf;
        }

        .svc-card__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .svc-card__body {
            padding: 18px 20px 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .svc-card h3 {
            margin: 0 0 6px;
            font-size: 16.5px;
            color: #0d0d0d;
            font-weight: 700;
            line-height: 1.25;
        }

        .svc-card__desc {
            font-size: 13px;
            color: #5a5a5a;
            line-height: 1.55;
            margin: 0 0 14px;
            flex: 1;
        }

        .svc-card__cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #b28333;
            text-decoration: none;
            letter-spacing: 0.02em;
        }

        .svc-card__cta:hover {
            color: #95702c;
        }

        /* ───── Countertops section ───── */
        .ct-intro {
            max-width: 820px;
            margin: 0 auto 36px;
            text-align: center;
            font-size: 15.5px;
            line-height: 1.75;
            color: #5a5a5a;
        }

        .ct-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 18px;
            margin-bottom: 44px;
        }

        .ct-type {
            background: #fff;
            border: 1px solid #ece5d6;
            border-radius: 14px;
            padding: 26px 24px;
        }

        .ct-type__icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fff5e3 0%, #fde7c1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b28333;
            font-size: 17px;
            margin-bottom: 14px;
        }

        .ct-type h3 {
            margin: 0 0 8px;
            font-size: 17px;
            font-weight: 700;
            color: #0d0d0d;
        }

        .ct-type p {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.65;
            color: #5a5a5a;
        }

        .ct-slabs-title {
            text-align: center;
            font-size: 17px;
            font-weight: 700;
            color: #0d0d0d;
            margin: 0 0 6px;
        }

        .ct-slabs-sub {
            text-align: center;
            font-size: 13.5px;
            color: #6a6a6a;
            margin: 0 0 24px;
        }

        .ct-slabs {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .ct-slab {
            border: 1px solid #ece5d6;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }

        .ct-slab__img {
            aspect-ratio: 13/6;
            background: #faf6ed;
            overflow: hidden;
        }

        .ct-slab__img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .ct-slab:hover .ct-slab__img img {
            transform: scale(1.06);
        }

        .ct-slab__name {
            padding: 12px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #0d0d0d;
            line-height: 1.35;
        }

        .ct-slab__name span {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: #b28333;
            margin-top: 3px;
        }

        .ct-more {
            text-align: center;
            margin-top: 28px;
            font-size: 14px;
            color: #6a6a6a;
        }

        /* Sticky contact rail (right side — phone + sms + email) */
        .lp-rail {
            position: fixed;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 998;
        }

        .lp-rail__btn {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #b28333;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(178, 131, 51, 0.45);
            transition: transform 0.18s, background 0.18s;
            position: relative;
        }

        .lp-rail__btn:hover {
            background: #95702c;
            transform: scale(1.08);
        }

        .lp-rail__btn--sms {
            background: #16a34a;
            box-shadow: 0 6px 18px rgba(22, 163, 74, 0.4);
        }

        .lp-rail__btn--sms:hover {
            background: #128a3e;
        }

        .lp-rail__btn--mail {
            background: #1f2937;
            box-shadow: 0 6px 18px rgba(31, 41, 55, 0.4);
        }

        .lp-rail__btn--mail:hover {
            background: #0f172a;
        }

        .lp-rail__btn::after {
            content: attr(data-label);
            position: absolute;
            right: calc(100% + 10px);
            top: 50%;
            transform: translateY(-50%);
            background: #0d0d0d;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.15s;
        }

        .lp-rail__btn:hover::after {
            opacity: 1;
        }

        .lp-rail__btn--phone {
            animation: railPulse 2.4s ease-out infinite;
        }

        @keyframes railPulse {
            0% {
                box-shadow: 0 6px 18px rgba(178, 131, 51, 0.45), 0 0 0 0 rgba(178, 131, 51, 0.55);
            }

            70% {
                box-shadow: 0 6px 18px rgba(178, 131, 51, 0.45), 0 0 0 14px rgba(178, 131, 51, 0);
            }

            100% {
                box-shadow: 0 6px 18px rgba(178, 131, 51, 0.45), 0 0 0 0 rgba(178, 131, 51, 0);
            }
        }

        /* Reviews */
        .rv-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        .rv-card {
            background: #fff;
            border: 1px solid #ece5d6;
            border-radius: 14px;
            padding: 22px;
        }

        .rv-card__stars {
            color: #b28333;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .rv-card__quote {
            margin: 0 0 14px;
            font-style: italic;
            font-size: 14.5px;
            line-height: 1.6;
            color: #2a2a2a;
            word-break: break-word;
        }

        .rv-card__who {
            font-size: 13px;
            color: #0d0d0d;
            font-weight: 700;
        }

        .rv-card__loc {
            font-size: 12.5px;
            color: #95702c;
            margin-top: 2px;
        }

        .rv-aggr {
            text-align: center;
            margin: 0 0 28px;
            font-size: 16px;
            color: #5a5a5a;
        }

        .rv-aggr strong {
            color: #0d0d0d;
            font-size: 22px;
            margin-right: 4px;
        }

        .rv-aggr__stars {
            color: #b28333;
            letter-spacing: 3px;
            font-size: 18px;
            margin-right: 8px;
        }

        /* How it works */
        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .step {
            text-align: center;
            padding: 24px 18px;
            background: #fff;
            border-radius: 14px;
            border: 1px solid #ece5d6;
        }

        .step__n {
            display: inline-flex;
            width: 40px;
            height: 40px;
            background: #b28333;
            color: #fff;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .step h3 {
            margin: 0 0 6px;
            font-size: 16.5px;
            color: #0d0d0d;
            font-weight: 700;
        }

        .step p {
            margin: 0;
            font-size: 13.5px;
            color: #5a5a5a;
            line-height: 1.55;
        }

        /* FAQ */
        .faq-list {
            max-width: 720px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .faq-item {
            background: #fff;
            border: 1px solid #ece5d6;
            border-radius: 12px;
        }

        .faq-item summary {
            list-style: none;
            cursor: pointer;
            padding: 16px 20px;
            font-weight: 700;
            color: #0d0d0d;
            font-size: 14.5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary i {
            color: #b28333;
            font-size: 13px;
            transition: transform 0.2s;
            flex: none;
        }

        .faq-item[open] summary i {
            transform: rotate(45deg);
        }

        .faq-item__a {
            padding: 0 20px 18px;
            font-size: 14px;
            line-height: 1.7;
            color: #5a5a5a;
        }

        /* Final CTA */
        .final-cta {
            background: linear-gradient(135deg, #0d0d0d 0%, #1f1f1f 100%);
            color: #fff;
            padding: 70px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .final-cta::before {
            content: '';
            position: absolute;
            top: -100px;
            left: 50%;
            width: 480px;
            height: 480px;
            background: radial-gradient(closest-side, rgba(178, 131, 51, 0.22), transparent 70%);
            transform: translateX(-50%);
        }

        .final-cta__inner {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .final-cta h2 {
            color: #fff;
            margin: 0 0 12px;
            font-size: clamp(26px, 3.4vw, 34px);
        }

        .final-cta p {
            color: rgba(255, 255, 255, 0.78);
            margin: 0 0 26px;
            font-size: 16px;
            line-height: 1.6;
        }

        .final-cta__buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
        }

        .btn-primary,
        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 28px;
            border-radius: 999px;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
        }

        .btn-primary {
            background: #b28333;
            color: #fff !important;
        }

        .btn-primary:hover {
            background: #95702c;
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.08);
            color: #fff !important;
            border: 1.5px solid rgba(255, 255, 255, 0.3);
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.14);
        }

        /* ───── Submission feedback (toast + inline banner + success state) ───── */
        .lp-toast {
            position: fixed;
            top: 22px;
            left: 50%;
            transform: translateX(-50%) translateY(-12px);
            background: #0d0d0d;
            color: #fff;
            padding: 14px 22px;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 600;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            max-width: calc(100vw - 32px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s, transform 0.25s;
        }

        .lp-toast.is-show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        .lp-toast--ok {
            background: #166534;
        }

        .lp-toast--err {
            background: #991b1b;
        }

        .lp-toast i {
            font-size: 18px;
        }

        .lp-toast button {
            background: transparent;
            color: rgba(255, 255, 255, 0.75);
            border: none;
            font-size: 18px;
            cursor: pointer;
            padding: 0 0 0 6px;
        }

        .lp-toast button:hover {
            color: #fff;
        }

        .f-banner {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 16px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .f-banner i {
            font-size: 16px;
            margin-top: 1px;
            flex: none;
        }

        .f-banner--err {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .f-banner--err i {
            color: #dc2626;
        }

        .form-success {
            text-align: center;
            padding: 12px 0 4px;
        }

        .form-success__icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            animation: ssPop 0.4s ease-out;
        }

        @keyframes ssPop {
            0% {
                transform: scale(0.6);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .form-success h3 {
            margin: 0 0 8px;
            font-size: 22px;
            color: #0d0d0d;
            font-weight: 800;
        }

        .form-success p {
            margin: 0 0 18px;
            font-size: 14.5px;
            color: #5a5a5a;
            line-height: 1.6;
        }

        .form-success__call {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            background: #b28333;
            color: #fff !important;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14.5px;
        }

        .form-success__call:hover {
            background: #95702c;
        }

        /* Mini footer */
        .lp-foot {
            padding: 22px 0;
            background: #0d0d0d;
            color: rgba(255, 255, 255, 0.55);
            text-align: center;
            font-size: 12.5px;
        }

        .lp-foot a {
            color: #f5d9a8;
            text-decoration: none;
        }

        /* ───── Mobile ───── */
        @media (max-width: 900px) {
            .hero__grid {
                grid-template-columns: 1fr;
                gap: 36px;
                padding: 40px 0 50px;
            }

            .steps {
                grid-template-columns: 1fr;
            }

            .lp-rail {
                right: 10px;
                gap: 8px;
            }

            .lp-rail__btn {
                width: 46px;
                height: 46px;
                font-size: 16px;
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 0 16px;
            }

            .lp-top {
                padding: 10px 0;
                font-size: 12px;
            }

            .lp-top__brand-text small {
                display: none;
            }

            .form-card {
                padding: 24px;
            }

            .f-grid2 {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 50px 0;
            }

            .ct-slabs {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .lp-rail {
                right: 8px;
            }

            .lp-rail__btn {
                width: 44px;
                height: 44px;
                font-size: 15px;
            }

            .lp-rail__btn::after {
                display: none;
            }

            /* labels off on mobile */
        }
    </style>
</head>

<body>

    <!-- Top bar — logo + phone (no menu) -->
    <div class="lp-top">
        <div class="container lp-top__inner">
            <a class="lp-top__brand" href="<?= htmlspecialchars($__base, ENT_QUOTES, 'UTF-8') ?>">
                <img src="<?= htmlspecialchars($__base . $__logo, ENT_QUOTES, 'UTF-8') ?>" alt="Southlake Floors TX">
                <span class="lp-top__brand-text">
                    <small>Family-Owned · 20+ Yrs</small>
                    <strong>Southlake Floors TX</strong>
                </span>
            </a>
            <a class="lp-top__phone" href="tel:<?= htmlspecialchars($__telH, ENT_QUOTES, 'UTF-8') ?>">
                <i class="fa-solid fa-phone"></i>
                <span><?= htmlspecialchars($__phone, ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        </div>
    </div>

    <!-- ===== Hero with form ===== -->
    <section class="hero">
        <div class="container">
            <div class="hero__grid">
                <div>
                    <span class="hero__pill"><i class="fa-solid fa-bolt"></i> Same-day estimate</span>
                    <h1>
                        <em><?= $__headline ?></em><br>
                        From a contractor who actually answers the phone.
                    </h1>

                    <?php if ($__isCounter): ?>
                        <p class="hero__sub">
                            Family-owned, locally based in Keller. We fabricate and install granite, quartz, and marble
                            countertops across DFW. We come out free, take digital laser measurements, walk you through
                            edge profiles and seam placement, and hand you a fixed-price written quote — no pressure,
                            no upsells, no salesmen pretending to be fabricators.
                        </p>
                        <ul class="hero__bullets">
                            <li><i class="fa-solid fa-check"></i> Free in-home measurement &amp; same-day quote</li>
                            <li><i class="fa-solid fa-check"></i> View the actual slab before you commit — no sample chips</li>
                            <li><i class="fa-solid fa-check"></i> Digital laser templating &amp; CNC fabrication</li>
                            <li><i class="fa-solid fa-check"></i> Sink cutouts, edge profiling &amp; first seal included</li>
                            <li><i class="fa-solid fa-check"></i> Licensed, insured, family-owned (not a franchise)</li>
                        </ul>
                    <?php else: ?>
                        <p class="hero__sub">
                            Family-owned, locally based in Keller. 1,000+ DFW projects completed. We come out free, measure,
                            check your subfloor, and hand you a fixed-price written quote on the spot — no pressure, no
                            upsells, no salesmen pretending to be installers.
                        </p>
                        <ul class="hero__bullets">
                            <li><i class="fa-solid fa-check"></i> Free in-home measurement &amp; same-day quote</li>
                            <li><i class="fa-solid fa-check"></i> Flooring <em style="font-style:normal;color:#f5d9a8">and</em> countertops — one crew, one quote</li>
                            <li><i class="fa-solid fa-check"></i> Licensed, insured, family-owned (not a franchise)</li>
                            <li><i class="fa-solid fa-check"></i> Written quotes — clear, detailed, no surprises</li>
                            <li><i class="fa-solid fa-check"></i> 1-year workmanship warranty + manufacturer warranty</li>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="form-card" id="lp-form-card">
                    <?php if ($__sent): ?>
                        <!-- Success state — swaps in after a successful submission. -->
                        <div class="form-success">
                            <div class="form-success__icon"><i class="fa-solid fa-check"></i></div>
                            <h3>Got it — your request is in.</h3>
                            <p>We've received your details and will reach out within <strong>1 business day</strong> to set
                                up your free in-home estimate. Want to skip the wait?</p>
                            <a class="form-success__call" href="tel:<?= htmlspecialchars($__telH, ENT_QUOTES, 'UTF-8') ?>">
                                <i class="fa-solid fa-phone"></i> Call us now:
                                <?= htmlspecialchars($__phone, ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <span class="form-card__urgency"><i class="fa-solid fa-circle"></i> Quotes booking 1–2 business days
                            out</span>
                        <h2 class="form-card__h">Get your free <?= $__isCounter ? 'countertop' : 'project' ?> quote</h2>
                        <p class="form-card__sub">Takes 30 seconds. We respond within 1 business day.</p>

                        <?php if ($__error !== ''): ?>
                            <div class="f-banner f-banner--err">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span><?= htmlspecialchars($__error, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= htmlspecialchars($__base, ENT_QUOTES, 'UTF-8') ?>sendemail"
                            id="lp-form" novalidate>
                            <?= function_exists('csrf_field') ? csrf_field() : '' ?>
                            <input type="hidden" name="source" value="ad-landing">
                            <input type="hidden" name="form_ts" value="<?= time() ?>">

                            <!-- UTM tracking — populated by JS at page load -->
                            <input type="hidden" name="utm_source" id="utm_source">
                            <input type="hidden" name="utm_medium" id="utm_medium">
                            <input type="hidden" name="utm_campaign" id="utm_campaign">
                            <input type="hidden" name="utm_term" id="utm_term">
                            <input type="hidden" name="utm_content" id="utm_content">

                            <!-- Honeypot (CSS hides visually; AT users see the warning label) -->
                            <div class="honeypot">
                                <label for="fq-honeypot-website">Website (leave blank)</label>
                                <input id="fq-honeypot-website" type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="f-grid2">
                                <div class="f-row">
                                    <label>First name *</label>
                                    <input type="text" name="username" required maxlength="100" placeholder="First name" aria-label="First name">
                                </div>
                                <div class="f-row">
                                    <label>Phone *</label>
                                    <input type="tel" name="phone" required maxlength="40" placeholder="(555) 123-4567" aria-label="Phone number">
                                </div>
                            </div>

                            <div class="f-row">
                                <label>Email *</label>
                                <input type="email" name="email" required maxlength="190" placeholder="you@example.com" aria-label="Email address">
                            </div>

                            <div class="f-grid2">
                                <div class="f-row">
                                    <label>City *</label>
                                    <input type="text" name="location" required maxlength="100"
                                        placeholder="<?= $__city ?: 'Southlake, TX' ?>"
                                        value="<?= $__city ? htmlspecialchars($__city . ', TX', ENT_QUOTES, 'UTF-8') : '' ?>"
                                        aria-label="City">
                                </div>
                                <div class="f-row">
                                    <label>Project type *</label>
                                    <select name="project_type" required aria-label="Project type">
                                        <?php
                                        $__ptGroups = [
                                            'Countertops' => ['Granite Countertops', 'Quartz Countertops', 'Marble Countertops', 'Quartzite Countertops', 'Bathroom Vanity Top', 'Kitchen Island'],
                                            'Flooring'    => ['Hardwood', 'Luxury Vinyl Plank', 'Tile &amp; Stone', 'Laminate', 'Refinishing', 'Bathroom / Shower', 'Stairs'],
                                        ];
                                        // Countertop-driven ads see countertops listed first.
                                        if (!$__isCounter) {
                                            $__ptGroups = array_reverse($__ptGroups, true);
                                        }
                                        foreach ($__ptGroups as $__grp => $__opts): ?>
                                            <optgroup label="<?= $__grp ?>">
                                                <?php foreach ($__opts as $pt):
                                                    $sel = ($__svc && strcasecmp(strip_tags(html_entity_decode($pt)), strip_tags(html_entity_decode($__svc['label']))) === 0) ? ' selected' : ''; ?>
                                                    <option<?= $sel ?>><?= $pt ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        <?php endforeach; ?>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="f-row">
                                <label>Tell us about your project <small
                                        style="color:#8b8b8b;font-weight:500">(optional)</small></label>
                                <textarea name="message"
                                    placeholder="<?= $__isCounter ? 'Linear feet, kitchen layout, sink type, timeline, any questions…' : 'Square footage, rooms, timeline, any questions…' ?>"
                                    aria-label="Tell us about your project"></textarea>
                            </div>

                            <button type="submit" class="f-submit">
                                <i class="fa-solid fa-clipboard-check"></i> Get my free quote →
                            </button>
                            <p class="f-note">By submitting, you agree we may contact you about your project. No spam — we
                                use your info only to reply.</p>
                        </form>
                    <?php endif; // /$__sent ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating toast (shown via JS based on ?sent / ?error) -->
    <?php if ($__sent || $__error !== ''): ?>
        <div class="lp-toast <?= $__sent ? 'lp-toast--ok' : 'lp-toast--err' ?>" id="lp-toast" role="status"
            aria-live="polite">
            <i class="fa-solid <?= $__sent ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <span><?= $__sent
                ? 'Your request was sent — we\'ll be in touch within 1 business day.'
                : htmlspecialchars($__error, ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" aria-label="Dismiss" onclick="this.parentNode.classList.remove('is-show')">×</button>
        </div>
    <?php endif; ?>

    <!-- ===== Trust strip ===== -->
    <section class="trust">
        <div class="container">
            <div class="trust__grid">
                <div class="trust__item"><i class="fa-solid fa-id-badge"></i>
                    <div><strong>Licensed</strong><span>Texas contractor</span></div>
                </div>
                <div class="trust__item"><i class="fa-solid fa-shield-halved"></i>
                    <div><strong>Insured</strong><span>Full coverage</span></div>
                </div>
                <div class="trust__item"><i class="fa-solid fa-medal"></i>
                    <div><strong>20+ Years</strong><span>Hands-on install</span></div>
                </div>
                <div class="trust__item"><i class="fa-solid fa-house-chimney"></i>
                    <div><strong>Family-Owned</strong><span>Local DFW</span></div>
                </div>
                <div class="trust__item"><i class="fa-solid fa-handshake"></i>
                    <div><strong>Written Quotes</strong><span>No surprises</span></div>
                </div>
            </div>
        </div>
    </section>

    <?php
    // Countertops section markup — rendered in a different position depending on
    // whether the visitor arrived from a countertop ad.
    ob_start(); ?>
    <section class="section<?= $__isCounter ? '' : ' section--alt' ?>" id="countertops">
        <div class="container">
            <h2>Granite, quartz &amp; marble countertops</h2>
            <p class="section__sub">Fabricated and installed by our own crew — kitchens, islands, and bathroom vanities across DFW.</p>

            <p class="ct-intro">
                We handle the whole job in-house: slab selection at the yard, digital laser templating, CNC fabrication,
                edge profiling, sink and cooktop cutouts, seam placement, installation, and the first seal. One fixed
                price quoted up front, with nothing added after you sign.
            </p>

            <div class="ct-types">
                <div class="ct-type">
                    <div class="ct-type__icon"><i class="fa-solid fa-mountain"></i></div>
                    <h3>Granite</h3>
                    <p>Natural quarried stone with unique veining in every slab. Handles direct heat straight from the pan
                        — the strongest choice for kitchens that get cooked in daily. Needs sealing roughly once a year.</p>
                </div>
                <div class="ct-type">
                    <div class="ct-type__icon"><i class="fa-solid fa-gem"></i></div>
                    <h3>Quartz</h3>
                    <p>Engineered and non-porous, so it never needs sealing and shrugs off wine, oil, and citrus. Highly
                        consistent pattern — the right call when you want a predictable look across a large island.</p>
                </div>
                <div class="ct-type">
                    <div class="ct-type__icon"><i class="fa-solid fa-feather"></i></div>
                    <h3>Marble</h3>
                    <p>Classic soft veining and a naturally cool surface that bakers prefer. Best specified for vanities
                        and dedicated baking stations rather than full kitchen perimeters, since it reacts to acids.</p>
                </div>
            </div>

            <?php if ($__slabs): ?>
            <h3 class="ct-slabs-title">Currently in stock</h3>
            <p class="ct-slabs-sub">A sample of what's on the floor right now.</p>

            <div class="ct-slabs">
                <?php foreach ($__slabs as $__sl):
                    $__slImg = $__base . ltrim($__sl['image'], '/'); ?>
                    <div class="ct-slab">
                        <div class="ct-slab__img">
                            <img src="<?= htmlspecialchars($__slImg, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($__sl['name'], ENT_QUOTES, 'UTF-8') ?> countertop slab — DFW"
                                loading="lazy" width="1400" height="646">
                        </div>
                        <div class="ct-slab__name">
                            <?= htmlspecialchars($__sl['name'], ENT_QUOTES, 'UTF-8') ?>
                            <span><?= htmlspecialchars(strtolower($__sl['size']), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <p class="ct-more">
                Stock rotates as containers arrive. Don't see your colour? We source additional granite, quartz, and
                marble through our supplier network — usually within one to two weeks.
            </p>
        </div>
    </section>
    <?php $__countertopsSection = ob_get_clean(); ?>

    <!-- Countertops first when the visitor came from a countertop ad -->
    <?php if ($__isCounter) { echo $__countertopsSection; } ?>

    <!-- ===== Flooring services (DB-driven) ===== -->
    <section class="section<?= $__isCounter ? ' section--alt' : '' ?>">
        <div class="container">
            <h2><?= $__isCounter ? 'We also do flooring' : 'What we install' ?></h2>
            <p class="section__sub">Material + labor + standard prep — handled by our own DFW crew.</p>
            <div class="svc-grid">
                <?php
                if (empty($__services)) {
                    $__services = [
                        ['slug' => 'hardwood-flooring-installation', 'title' => 'Hardwood Flooring', 'featured_image' => 'assets/images/services/64d25a6fd787-1776981379.webp', 'short_description' => 'Solid & engineered hardwood — wide-plank European white oak available.'],
                        ['slug' => 'luxury-vinyl-plank-installation', 'title' => 'Luxury Vinyl Plank', 'featured_image' => 'assets/images/services/630bd7086b61-1776981620.webp', 'short_description' => '100% waterproof — perfect for kitchens, basements, kid & pet homes.'],
                        ['slug' => 'tile-and-stone-flooring', 'title' => 'Tile & Stone', 'featured_image' => 'assets/images/services/fefd5892bc06-1776981801.webp', 'short_description' => 'Porcelain, ceramic, marble. Bathrooms, showers, backsplashes.'],
                        ['slug' => 'hardwood-refinishing-and-sanding', 'title' => 'Hardwood Refinishing', 'featured_image' => 'assets/images/services/5c0c6ae843ad-1776982005.webp', 'short_description' => 'Sand, stain, recoat — bring tired floors back to like-new.'],
                    ];
                }
                foreach ($__services as $s):
                    $img = trim((string) ($s['featured_image'] ?? ''));
                    if ($img === '')
                        continue;
                    $imgUrl = preg_match('#^https?://#i', $img) ? $img : ($__base . ltrim($img, '/'));
                    $svcUrl = $__base . 'services/' . rawurlencode($s['slug']);
                    $desc = $s['short_description'] ?? '';
                    ?>
                    <a class="svc-card" href="<?= htmlspecialchars($svcUrl, ENT_QUOTES, 'UTF-8') ?>"
                        style="text-decoration:none;color:inherit;">
                        <div class="svc-card__img">
                            <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($s['title'], ENT_QUOTES, 'UTF-8') ?> — DFW installation"
                                loading="lazy">
                        </div>
                        <div class="svc-card__body">
                            <h3><?= htmlspecialchars($s['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="svc-card__desc"><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                            <span class="svc-card__cta">Get a quote for this <i class="fa-solid fa-arrow-right"
                                    style="font-size:11px;"></i></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Countertops after flooring on the generic / flooring-ad version -->
    <?php if (!$__isCounter) { echo $__countertopsSection; } ?>

    <!-- ===== Reviews ===== -->
    <?php if ($__reviews): ?>
        <section class="section section--alt">
            <div class="container">
                <h2>What our DFW customers say</h2>
                <div class="rv-aggr">
                    <span class="rv-aggr__stars"><?= str_repeat('★', max(1, (int) round($__aggr['avg']))) ?></span>
                    <strong><?= htmlspecialchars((string) $__aggr['avg'], ENT_QUOTES, 'UTF-8') ?></strong> / 5 from
                    <strong><?= (int) $__aggr['count'] ?></strong> verified reviews
                </div>
                <div class="rv-grid">
                    <?php foreach ($__reviews as $r): ?>
                        <div class="rv-card">
                            <div class="rv-card__stars"><?= str_repeat('★', (int) $r['rating']) ?></div>
                            <p class="rv-card__quote">"<?= htmlspecialchars($r['quote'], ENT_QUOTES, 'UTF-8') ?>"</p>
                            <div class="rv-card__who"><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="rv-card__loc"><?= htmlspecialchars($r['location'], ENT_QUOTES, 'UTF-8') ?> ·
                                <?= htmlspecialchars($r['service'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ===== How it works ===== -->
    <section class="section">
        <div class="container">
            <h2>How it works</h2>
            <p class="section__sub">Three steps. Zero pressure. We respond within one business day.</p>
            <div class="steps">
                <div class="step">
                    <span class="step__n">1</span>
                    <h3>Free home visit</h3>
                    <?php if ($__isCounter): ?>
                        <p>We come out, measure your layout, and review edge profiles and seam placement in your actual kitchen.</p>
                    <?php else: ?>
                        <p>We come out, measure, check your subfloor, and review samples in your actual lighting.</p>
                    <?php endif; ?>
                </div>
                <div class="step">
                    <span class="step__n">2</span>
                    <h3>Fixed-price quote</h3>
                    <p>Written quote with everything broken down — what you sign is what you pay.</p>
                </div>
                <div class="step">
                    <span class="step__n">3</span>
                    <h3><?= $__isCounter ? 'Template &amp; install' : 'Pro install' ?></h3>
                    <?php if ($__isCounter): ?>
                        <p>Digital templating, CNC fabrication, then install — most kitchens finish inside 1–2 weeks.</p>
                    <?php else: ?>
                        <p>Our own crew. Most jobs finish in 2–5 days. Walk-through + 1-year warranty.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FAQ ===== -->
    <section class="section section--alt">
        <div class="container">
            <h2>Questions homeowners ask</h2>
            <p class="section__sub">The most common questions before booking a quote.</p>
            <div class="faq-list">
                <details class="faq-item" open>
                    <summary>Is the estimate really free?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">Yes — completely free. We come out, measure, walk through samples or slabs,
                        and hand you a fixed-price written quote. No obligation. We'd rather walk away
                        from a job that isn't a fit than pressure-sell.</div>
                </details>
                <details class="faq-item">
                    <summary>How long does a countertop job take?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">One to two weeks from templating to installation. Digital templating takes
                        about an hour once cabinets are set and level, fabrication runs three to five business days, and
                        installation day is usually finished in four to six hours for a standard kitchen.</div>
                </details>
                <details class="faq-item">
                    <summary>Granite or quartz — which should I pick?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">Depends on how you cook and how much maintenance you want. Granite is natural
                        stone, handles hot pans directly, and no two slabs are alike — but it needs sealing roughly once a
                        year. Quartz is non-porous, never needs sealing, and gives you a consistent pattern. We'll give
                        you a straight answer at the estimate rather than pushing whichever costs more.</div>
                </details>
                <details class="faq-item">
                    <summary>Will my countertop have visible seams?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">Any kitchen larger than a single slab will have at least one seam — that's
                        unavoidable with natural stone. What matters is placement. We position seams out of primary
                        sightlines, follow the vein direction, and colour-match the joining compound so the line reads as
                        part of the stone.</div>
                </details>
                <details class="faq-item">
                    <summary>How long does flooring installation take?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">Most DFW homes finish in 2–5 days. A 600 sq ft single-room hardwood install
                        is usually 2 days. A whole-floor 1,500 sq ft project runs 4–5 days. We give you an exact
                        timeline at the estimate.</div>
                </details>
                <details class="faq-item">
                    <summary>Do you work in my city?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">We serve the entire DFW metroplex — Southlake, Keller, Grapevine,
                        Colleyville, Frisco, Plano, Fort Worth, Dallas, McKinney, Allen, Flower Mound, and 50+ more
                        cities. If you're within an hour of Keller, we cover you.</div>
                </details>
                <details class="faq-item">
                    <summary>What warranty do you offer?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">Materials carry the full manufacturer warranty. Our installation workmanship
                        is warrantied for 1 year — anything that gaps, shifts, or fails because of how we installed it
                        gets fixed at no charge.</div>
                </details>
                <details class="faq-item">
                    <summary>What if my budget is tight?<i class="fa-solid fa-plus"></i></summary>
                    <div class="faq-item__a">We'll be honest — we'll tell you when LVP is a smarter call than hardwood
                        for your situation, or when a mid-tier granite gets you 90% of the look of an exotic slab. We've
                        installed every tier from rental-grade to luxury custom. The free estimate is the right place to
                        talk through options.</div>
                </details>
            </div>
        </div>
    </section>

    <!-- ===== Final CTA ===== -->
    <section class="final-cta">
        <div class="final-cta__inner">
            <h2>Ready for a real quote?</h2>
            <p>Same-day estimates. We respond within one business day, not three. No call centers, no scripted upsells.
            </p>
            <div class="final-cta__buttons">
                <a class="btn-primary" href="#lp-form"
                    onclick="var f=document.querySelector('#lp-form input[name=\'username\']'); if(f) f.focus(); return true;"><i
                        class="fa-solid fa-clipboard-check"></i> Get my free quote</a>
                <a class="btn-ghost" href="tel:<?= htmlspecialchars($__telH, ENT_QUOTES, 'UTF-8') ?>"><i
                        class="fa-solid fa-phone"></i> Or call
                    <?= htmlspecialchars($__phone, ENT_QUOTES, 'UTF-8') ?></a>
            </div>
        </div>
    </section>

    <!-- Sticky contact rail (right side — phone + sms + email, desktop & mobile) -->
    <div class="lp-rail" aria-label="Contact options">
        <a class="lp-rail__btn lp-rail__btn--phone" href="tel:<?= htmlspecialchars($__telH, ENT_QUOTES, 'UTF-8') ?>"
            data-label="Call <?= htmlspecialchars($__phone, ENT_QUOTES, 'UTF-8') ?>"
            aria-label="Call <?= htmlspecialchars($__phone, ENT_QUOTES, 'UTF-8') ?>">
            <i class="fa-solid fa-phone"></i>
        </a>
        <!--<a class="lp-rail__btn lp-rail__btn--sms" href="sms:<?= htmlspecialchars($__telH, ENT_QUOTES, 'UTF-8') ?>"-->
        <!--    data-label="Text us" aria-label="Send us a text message">-->
        <!--    <i class="fa-solid fa-comment-sms"></i>-->
        <!--</a>-->
        <a class="lp-rail__btn lp-rail__btn--mail" href="mailto:<?= htmlspecialchars($__email, ENT_QUOTES, 'UTF-8') ?>"
            data-label="<?= htmlspecialchars($__email, ENT_QUOTES, 'UTF-8') ?>"
            aria-label="Email <?= htmlspecialchars($__email, ENT_QUOTES, 'UTF-8') ?>">
            <i class="fa-solid fa-envelope"></i>
        </a>
    </div>

    <footer class="lp-foot">
        <div class="container">
            © <?= date('Y') ?> Southlake Floors TX · Family-owned, licensed, insured ·
            <a href="<?= htmlspecialchars($__base, ENT_QUOTES, 'UTF-8') ?>privacy">Privacy</a> ·
            <a href="<?= htmlspecialchars($__base, ENT_QUOTES, 'UTF-8') ?>terms">Terms</a>
        </div>
    </footer>

    <script>
        // Capture UTM + ad context into hidden form fields so the lead arrives
        // with full attribution data.
        (function () {
            var qs = new URLSearchParams(window.location.search);
            ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(function (k) {
                var el = document.getElementById(k);
                if (el && qs.get(k)) el.value = qs.get(k);
            });

            // Append UTM context onto the message so it persists on the lead.
            var form = document.getElementById('lp-form');
            if (!form) return;
            form.addEventListener('submit', function () {
                var notes = [];
                ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(function (k) {
                    var v = qs.get(k);
                    if (v) notes.push(k + '=' + v);
                });
                var sv = qs.get('service'); if (sv) notes.push('ad_service=' + sv);
                var ct = qs.get('city'); if (ct) notes.push('ad_city=' + ct);
                if (notes.length) {
                    var msg = form.querySelector('[name="message"]');
                    if (msg) msg.value = (msg.value ? msg.value + '\n\n' : '') + '— Ad context —\n' + notes.join('\n');
                }
            });
        })();

        // Submission-feedback toast: show, scroll the form-card into view, then
        // strip ?sent / ?error from the URL so a refresh doesn't replay it.
        (function () {
            var toast = document.getElementById('lp-toast');
            var qs = new URLSearchParams(window.location.search);
            var sent = qs.get('sent') === '1';
            var err = qs.get('error');

            if (toast) {
                // Reveal after a tick so the CSS transition runs.
                setTimeout(function () { toast.classList.add('is-show'); }, 60);
                // Auto-hide success after 7s; keep errors until user dismisses.
                if (sent) {
                    setTimeout(function () { toast.classList.remove('is-show'); }, 7000);
                }
            }

            // Scroll the form card into view so the user sees the success/error state.
            var card = document.getElementById('lp-form-card');
            if (card && (sent || err)) {
                setTimeout(function () { card.scrollIntoView({ behavior: 'smooth', block: 'center' }); }, 120);
            }

            // ✅ FIRE GOOGLE ADS CONVERSION ON SUCCESS (Quote Request)
            if (sent) {
                if (typeof gtag === 'function') {
                    gtag('event', 'conversion', {
                        'send_to': 'AW-18124552163/g-4VCPXT76kcEOPvusJD',
                        'value': 50.0,
                        'currency': 'USD'
                    });
                }
                // if (typeof fbq === 'function') fbq('track', 'Lead');
            }

            // Clean the URL so refresh / back-button don't re-trigger the message.
            if ((sent || err) && window.history && window.history.replaceState) {
                ['sent', 'error'].forEach(function (k) { qs.delete(k); });
                var clean = window.location.pathname + (qs.toString() ? '?' + qs.toString() : '') + window.location.hash;
                window.history.replaceState({}, document.title, clean);
            }
        })();
    </script>
</body>

</html>