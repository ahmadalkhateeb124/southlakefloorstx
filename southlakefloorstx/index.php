<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Pretty-URL router.
// .htaccess rewrites /foo/bar -> ?url=foo&puid=bar, so $requestUrl is the top-level segment.
$requestUrl = isset($_GET['url']) ? trim($_GET['url'], '/ ') : '/';
$SP         = isset($_GET['puid']) ? trim($_GET['puid'], '/ ') : '';

// Map friendly aliases -> actual page files under /pages/.
$aliases = [
    ''                 => 'home',
    '/'                => 'home',
    'home'             => 'home',
    'index'            => 'home',
    'about'            => 'about',
    'contact'          => 'contact',
    'Granitecountertops'=> 'Granitecountertops',
    'Inventory'          => 'Inventory',
    'blog'             => 'blog',
    'blog-detail'      => 'blog-detail',
    'projects'         => 'projectsgallery',
    'projectsgallery'  => 'projectsgallery',
    'projects-detail'  => 'project-detail',
    'project-detail'   => 'project-detail',
    'services'         => 'flooringservices',
    'flooringservices' => 'flooringservices',
    'service-detail'   => 'service-detail',
    'faq'              => 'faq',
    'clients'          => 'clients',
    'partners'         => 'clients',
    'privacy'          => 'privacy',
    'terms'            => 'terms',
    'sendemail'        => 'sendemail',
    'sendemail.php'    => 'sendemail',
    'sitemap'             => 'sitemap',
    'sitemap.xml'         => 'sitemap',
    'robots'              => 'robots',
    'robots.txt'          => 'robots',
    'manifest'            => 'manifest',
    'manifest.webmanifest'=> 'manifest',
    'manifest.json'       => 'manifest',
    'llms'                => 'llms',
    'llms.txt'            => 'llms',
    'llms.md'             => 'llms',

    // City landing pages — /flooring-{city}
    'flooring-southlake'   => 'location',
    'flooring-keller'      => 'location',
    'flooring-grapevine'   => 'location',
    'flooring-colleyville' => 'location',

    // Trust + coverage pages
    'service-areas'       => 'service-areas',
    'reviews'             => 'reviews',
    'leave-review'        => 'leave-review',
    'submit-review'       => 'submit-review',

    // Ad landing page (paid traffic only — noindex)
    'free-quote'          => 'free-quote',
];

$page = $aliases[$requestUrl] ?? $requestUrl;

// /blog/{slug} -> blog-detail ; /projects/{slug} -> project-detail ; /services/{slug} -> service-detail
if ($page === 'blog' && $SP !== '') {
    $page = 'blog-detail';
} elseif ($page === 'projectsgallery' && $SP !== '') {
    $page = 'project-detail';
} elseif ($page === 'flooringservices' && $SP !== '') {
    $page = 'service-detail';
}

$path = __DIR__ . '/pages/' . $page . '.php';

include_once __DIR__ . '/inc/conn.php';

// sendemail.php / submit-review.php / free-quote.php emit their own response (no layout).
if ($page === 'sendemail' || $page === 'submit-review' || $page === 'free-quote') {
    include_once __DIR__ . '/pages/' . $page . '.php';
    ob_end_flush();
    exit;
}

// sitemap.xml / robots.txt / manifest / llms.txt: emit their own content-type, no layout.
if ($page === 'sitemap' || $page === 'robots' || $page === 'manifest' || $page === 'llms') {
    while (ob_get_level() > 0) { ob_end_clean(); }
    include_once __DIR__ . '/pages/' . $page . '.php';
    exit;
}

// Render pattern: run the page into a buffer first so that $seo (and any page-
// specific variables) are populated BEFORE the header template renders.
$seo = [];
ob_start();
if (file_exists($path)) {
    include $path;
    $pageExists = true;
} else {
    http_response_code(404);
    include __DIR__ . '/pages/404.php';
    $pageExists = false;
}
$pageBody = ob_get_clean();

include_once __DIR__ . '/parts/header.php';
echo '<main id="main-content" role="main">';
echo $pageBody;
echo '</main>';
include_once __DIR__ . '/parts/footer.php';

ob_end_flush();
