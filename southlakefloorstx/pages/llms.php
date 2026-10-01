<?php
// ---------------------------------------------------------------------
// llms.txt — machine-readable site summary for AI / LLM crawlers.
// Spec: https://llmstxt.org/
// Generated dynamically from the CMS so it always reflects live content.
// ---------------------------------------------------------------------

if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
header_remove('Set-Cookie');
header_remove('Pragma');
header_remove('Expires');

header('Content-Type: text/markdown; charset=utf-8');
header('Cache-Control: public, max-age=3600');

$site  = rtrim($base_url ?? '/', '/') . '/';
$brand = 'Southlake Floors TX';

$desc  = function_exists('setting') ? trim((string)setting('site_description', '')) : '';
if ($desc === '') {
    $desc = 'Family-owned flooring contractor based in Southlake, Texas. We install hardwood, vinyl, tile, and laminate flooring across the Dallas–Fort Worth (DFW) metroplex with 20+ years of experience.';
}
$phone   = function_exists('setting') ? setting('contact_phone',   '') : '';
$email   = function_exists('setting') ? setting('contact_email',   '') : '';
$address = function_exists('setting') ? setting('contact_address', '') : '';

// ---- Live data --------------------------------------------------------
$services = [];
$projects = [];
$posts    = [];
$faqs     = [];
if (!empty($pdo)) {
    try {
        $services = $pdo->query("SELECT title, slug, COALESCE(excerpt, '') AS excerpt FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 30")->fetchAll();
    } catch (Throwable $e) {}
    try {
        $projects = $pdo->query("SELECT title, slug, COALESCE(description, '') AS description FROM projects WHERE is_published = 1 ORDER BY COALESCE(project_date, created_at) DESC, id DESC LIMIT 20")->fetchAll();
    } catch (Throwable $e) {}
    try {
        $posts = $pdo->query("SELECT title, slug, COALESCE(excerpt, '') AS excerpt FROM blog_posts WHERE is_published = 1 ORDER BY post_date DESC, id DESC LIMIT 30")->fetchAll();
    } catch (Throwable $e) {}
    try {
        $faqs = $pdo->query("SELECT question, answer FROM faq_items WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 20")->fetchAll();
    } catch (Throwable $e) {}
}

$strip = function ($s, $max = 140) {
    $s = trim(strip_tags((string)$s));
    if (mb_strlen($s) > $max) $s = rtrim(mb_substr($s, 0, $max - 1)) . '…';
    return $s;
};

// ---- Output -----------------------------------------------------------
echo "# {$brand}\n\n";
echo "> {$desc}\n\n";

echo "## Quick facts\n";
echo "- Business type: Flooring contractor (residential + light commercial)\n";
echo "- Service area: Southlake, Dallas, Fort Worth, Plano, Frisco, Keller, Grapevine, and the wider DFW metroplex (Texas, USA)\n";
echo "- Years in business: 20+\n";
if ($phone)   echo "- Phone: {$phone}\n";
if ($email)   echo "- Email: {$email}\n";
if ($address) echo "- Address: {$address}\n";
echo "- Free in-home estimates: Yes\n";
echo "- Languages: English\n";
echo "- Website: {$site}\n";
echo "\n";

echo "## Core pages\n";
echo "- [Home]({$site}): Overview of services and recent work.\n";
echo "- [About]({$site}about): Company story, team, and credentials.\n";
echo "- [Flooring services]({$site}flooringservices): Full list of installation services.\n";
echo "- [Project gallery]({$site}projectsgallery): Completed flooring installations across DFW.\n";
echo "- [Blog]({$site}blog): Buying guides, install tips, and care advice.\n";
echo "- [FAQ]({$site}faq): Answers to the most common flooring questions.\n";
echo "- [Contact]({$site}contact): Free estimate request, phone, email, and map.\n";
echo "\n";

if ($services) {
    echo "## Services\n";
    foreach ($services as $s) {
        $title = $s['title'];
        $slug  = $s['slug'];
        $line  = $strip($s['excerpt']);
        echo "- [{$title}]({$site}services/{$slug})" . ($line ? ": {$line}" : '') . "\n";
    }
    echo "\n";
}

if ($projects) {
    echo "## Recent projects\n";
    foreach ($projects as $p) {
        $title = $p['title'];
        $slug  = $p['slug'];
        $line  = $strip($p['description']);
        echo "- [{$title}]({$site}projects/{$slug})" . ($line ? ": {$line}" : '') . "\n";
    }
    echo "\n";
}

if ($posts) {
    echo "## Articles & guides\n";
    foreach ($posts as $p) {
        $title = $p['title'];
        $slug  = $p['slug'];
        $line  = $strip($p['excerpt']);
        echo "- [{$title}]({$site}blog/{$slug})" . ($line ? ": {$line}" : '') . "\n";
    }
    echo "\n";
}

if ($faqs) {
    echo "## Frequently asked questions\n";
    foreach ($faqs as $f) {
        $q = trim((string)$f['question']);
        $a = $strip($f['answer'], 280);
        echo "- **{$q}** {$a}\n";
    }
    echo "\n";
}

echo "## Optional\n";
echo "- [Sitemap]({$site}sitemap.xml): All public URLs with last-modified dates.\n";
echo "- [Robots policy]({$site}robots.txt): Crawler rules for public + AI agents.\n";
