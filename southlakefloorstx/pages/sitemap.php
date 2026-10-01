<?php
// ---------------------------------------------------------------------
// Dynamic XML sitemap.
// - W3C ISO-8601 <lastmod> on every URL (max of file mtime and DB updated_at).
// - Image sitemap extension for services, projects, and blog posts.
// - Omits <priority> and <changefreq> (Google ignores them as of 2019).
// - Clean cache headers + Last-Modified so crawlers honour it properly.
// ---------------------------------------------------------------------

// Stop PHP from attaching the PHPSESSID cookie and no-cache headers to a
// publicly-cacheable XML response.
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}
header_remove('Set-Cookie');
header_remove('Pragma');
header_remove('Expires');

$site = rtrim($base_url ?? '/', '/') . '/';
$root = rtrim($base_path ?? (__DIR__ . '/../'), '/') . '/';

/** Format any timestamp-ish input as ISO-8601. */
$iso = function ($v) {
    if (!$v) return null;
    $ts = is_numeric($v) ? (int)$v : strtotime((string)$v);
    return $ts ? date('c', $ts) : null;
};

/** Return the most recent of a set of candidate timestamps (ISO or null). */
$maxIso = function (array $candidates) use ($iso) {
    $best = 0;
    foreach ($candidates as $c) {
        if (!$c) continue;
        $ts = is_numeric($c) ? (int)$c : strtotime((string)$c);
        if ($ts && $ts > $best) $best = $ts;
    }
    return $best ? date('c', $best) : null;
};

/** Return mtime of a page file, or null. */
$fileMtime = function ($relPath) use ($root) {
    $full = $root . ltrim($relPath, '/');
    return @filemtime($full) ?: null;
};

$urls = [];

/**
 * Push one URL entry.
 * $images: array of ['loc' => absolute-url, 'caption' => optional] entries.
 */
$push = function ($path, $lastmod = null, array $images = []) use (&$urls, $site) {
    $urls[] = [
        'loc'     => $site . ltrim($path, '/'),
        'lastmod' => $lastmod,
        'images'  => $images,
    ];
};

// Freshness signals we reuse for pages that depend on DB content.
$latestService = null;
$latestProject = null;
$latestPost    = null;
try { $latestService = $pdo->query('SELECT MAX(updated_at) FROM services    WHERE is_published = 1')->fetchColumn() ?: null; } catch (Throwable $e) {}
try { $latestProject = $pdo->query('SELECT MAX(updated_at) FROM projects    WHERE is_published = 1')->fetchColumn() ?: null; } catch (Throwable $e) {}
try { $latestPost    = $pdo->query('SELECT MAX(updated_at) FROM blog_posts  WHERE is_published = 1')->fetchColumn() ?: null; } catch (Throwable $e) {}
$latestPage    = null;
$latestFaq     = null;
try { $latestPage    = $pdo->query('SELECT MAX(updated_at) FROM site_pages')->fetchColumn() ?: null; } catch (Throwable $e) {}
try { $latestFaq     = $pdo->query('SELECT MAX(updated_at) FROM faq_items WHERE is_active = 1')->fetchColumn() ?: null; } catch (Throwable $e) {}
$privacyRow = function_exists('site_page') ? site_page('privacy') : null;
$termsRow   = function_exists('site_page') ? site_page('terms')   : null;

// ---- Static pages. lastmod = max(file mtime, relevant DB updated_at) ----
$push('', $maxIso([$fileMtime('pages/home.php'),            $latestService, $latestProject, $latestPost]));
$push('about',            $iso($fileMtime('pages/about.php')));
$push('flooringservices', $maxIso([$fileMtime('pages/flooringservices.php'), $latestService]));
$push('projectsgallery',  $maxIso([$fileMtime('pages/projectsgallery.php'),  $latestProject]));
$push('blog',             $maxIso([$fileMtime('pages/blog.php'),             $latestPost]));
$push('contact',          $iso($fileMtime('pages/contact.php')));
$push('faq',              $maxIso([$fileMtime('pages/faq.php'),              $latestFaq]));
$push('privacy',          $maxIso([$fileMtime('pages/privacy.php'),          $privacyRow['updated_at'] ?? null]));
$push('terms',            $maxIso([$fileMtime('pages/terms.php'),            $termsRow['updated_at']   ?? null]));

// Countertops — granite service page + slab inventory
$push('Granitecountertops', $iso($fileMtime('pages/Granitecountertops.php')));
$push('Inventory',          $iso($fileMtime('pages/Inventory.php')));

// City landing pages — strong local-SEO signals.
$cityMtime = $fileMtime('pages/location.php');
foreach (['southlake', 'keller', 'grapevine', 'colleyville', 'plano', 'frisco', 'dallas', 'fort-worth'] as $__city) {
    $push('flooring-' . $__city, $iso($cityMtime));
}

// Trust + coverage pages
$push('service-areas', $iso($fileMtime('pages/service-areas.php')));
$push('reviews',       $iso($fileMtime('pages/reviews.php')));
$push('leave-review',  $iso($fileMtime('pages/leave-review.php')));
$push('clients',       $iso($fileMtime('pages/clients.php')));
// free-quote is a paid-ad landing page (noindex) — intentionally excluded from sitemap.

// ---- Services (+ featured image) ----
try {
    $rows = $pdo->query("SELECT slug, title, featured_image, updated_at FROM services WHERE is_published = 1 ORDER BY id DESC")->fetchAll();
    foreach ($rows as $r) {
        $imgs = [];
        if (!empty($r['featured_image'])) {
            $imgs[] = ['loc' => asset_url($r['featured_image']), 'caption' => $r['title'] ?? ''];
        }
        $push('services/' . rawurlencode($r['slug']), $iso($r['updated_at']), $imgs);
    }
} catch (Throwable $e) {}

// ---- Projects (+ cover + gallery images) ----
try {
    $rows = $pdo->query("SELECT id, slug, title, cover_image, updated_at FROM projects WHERE is_published = 1 ORDER BY id DESC")->fetchAll();
    if ($rows) {
        // Pull gallery images grouped by project (one query to avoid N+1).
        $pids = array_map(fn($r) => (int)$r['id'], $rows);
        $in   = implode(',', $pids);
        $gallery = [];
        try {
            $gRows = $pdo->query("SELECT project_id, image_path FROM project_images WHERE project_id IN ($in) ORDER BY project_id, sort_order ASC, id ASC")->fetchAll();
            foreach ($gRows as $g) { $gallery[(int)$g['project_id']][] = $g['image_path']; }
        } catch (Throwable $e) {}

        foreach ($rows as $r) {
            $imgs = [];
            if (!empty($r['cover_image'])) {
                $imgs[] = ['loc' => asset_url($r['cover_image']), 'caption' => $r['title'] ?? ''];
            }
            foreach (($gallery[(int)$r['id']] ?? []) as $gp) {
                $imgs[] = ['loc' => asset_url($gp), 'caption' => $r['title'] ?? ''];
                if (count($imgs) >= 50) break; // keep well under Google's 1000/URL cap
            }
            $push('projectsgallery/' . rawurlencode($r['slug']), $iso($r['updated_at']), $imgs);
        }
    }
} catch (Throwable $e) {}

// ---- Blog posts (+ featured image) ----
try {
    $rows = $pdo->query("SELECT slug, title, featured_image, COALESCE(updated_at, post_date) AS lm FROM blog_posts WHERE is_published = 1 ORDER BY id DESC")->fetchAll();
    foreach ($rows as $r) {
        $imgs = [];
        if (!empty($r['featured_image'])) {
            $imgs[] = ['loc' => asset_url($r['featured_image']), 'caption' => $r['title'] ?? ''];
        }
        $push('blog/' . rawurlencode($r['slug']), $iso($r['lm']), $imgs);
    }
} catch (Throwable $e) {}

// ---- Output ----
// Overall sitemap lastmod = max of every URL's lastmod. Powers the
// Last-Modified response header so crawlers can skip on 304.
$overallTs = 0;
foreach ($urls as $u) {
    if (!$u['lastmod']) continue;
    $ts = strtotime($u['lastmod']);
    if ($ts && $ts > $overallTs) $overallTs = $ts;
}

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');
if ($overallTs) header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $overallTs) . ' GMT');

$hasImages = false;
foreach ($urls as $u) { if (!empty($u['images'])) { $hasImages = true; break; } }

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
if ($hasImages) echo ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"';
echo ">\n";

foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if (!empty($u['lastmod'])) {
        echo '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
    }
    foreach ($u['images'] as $img) {
        if (empty($img['loc'])) continue;
        echo "    <image:image>\n";
        echo '      <image:loc>' . htmlspecialchars($img['loc'], ENT_QUOTES, 'UTF-8') . "</image:loc>\n";
        if (!empty($img['caption'])) {
            echo '      <image:caption>' . htmlspecialchars($img['caption'], ENT_QUOTES, 'UTF-8') . "</image:caption>\n";
        }
        echo "    </image:image>\n";
    }
    echo "  </url>\n";
}
echo '</urlset>' . "\n";