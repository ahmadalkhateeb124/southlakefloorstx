<?php
// ---------------------------------------------------------------------
// Admin PWA manifest — served at /admin/manifest.webmanifest.
// Separate from the public site manifest so the admin can be installed
// as its own standalone app with its own start URL (dashboard) + scope.
// ---------------------------------------------------------------------
require_once __DIR__ . '/inc/bootstrap.php';

header('Content-Type: application/manifest+json; charset=utf-8');
header('Cache-Control: public, max-age=86400'); // 1 day

$fav = function_exists('setting') ? trim((string)setting('favicon_path', '')) : '';

$abs = function ($rel) use ($base_url) {
    if (!$rel) return '';
    if (preg_match('#^https?://#i', $rel)) return $rel;
    return rtrim($base_url, '/') . '/' . ltrim($rel, '/');
};

if ($fav) {
    $iconUrl = $abs($fav);
    $icons = [
        ['src' => $iconUrl, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $iconUrl, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $iconUrl, 'sizes' => '180x180', 'type' => 'image/png'],
    ];
} else {
    $icons = [
        ['src' => $abs('assets/images/site/icon-192.png'),         'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $abs('assets/images/site/icon-512.png'),         'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $abs('assets/images/site/apple-touch-icon.png'), 'sizes' => '180x180', 'type' => 'image/png'],
    ];
}

$scope    = parse_url($admin_url, PHP_URL_PATH) ?: '/admin/';
$startUrl = $scope . 'dashboard.php';

$manifest = [
    'name'             => 'Texas Flooring Admin',
    'short_name'       => 'TF Admin',
    'description'      => 'Manage projects, leads, blog, and site settings for Southlake Floors TX.',
    'start_url'        => $startUrl,
    'scope'            => $scope,
    'id'               => $scope,
    'display'          => 'standalone',
    'orientation'     => 'any',
    'background_color' => '#f5f6f8',
    'theme_color'      => '#b28333',
    'icons'            => $icons,
    'categories'       => ['business', 'productivity'],
    'lang'             => 'en-US',
];

echo json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
