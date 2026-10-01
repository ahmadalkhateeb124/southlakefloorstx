<?php
// Serve the PWA manifest with the admin-uploaded favicon (or a sensible default).
header('Content-Type: application/manifest+json; charset=utf-8');
header('Cache-Control: public, max-age=604800'); // 1 week

$fav = function_exists('setting') ? trim((string)setting('favicon_path', '')) : '';

$abs = function ($rel) use ($base_url) {
    if (!$rel) return '';
    if (preg_match('#^https?://#i', $rel)) return $rel;
    return rtrim($base_url ?? '/', '/') . '/' . ltrim($rel, '/');
};

if ($fav) {
    // Admin uploaded one — use it for every icon size. Browsers will
    // scale it down as needed.
    $iconUrl = $abs($fav);
    $icons = [
        ['src' => $iconUrl, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $iconUrl, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $iconUrl, 'sizes' => '180x180', 'type' => 'image/png'],
    ];
} else {
    // Fall back to the pre-generated SF icons in /assets/images/site/
    $icons = [
        ['src' => $abs('assets/images/site/icon-192.png'),         'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $abs('assets/images/site/icon-512.png'),         'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ['src' => $abs('assets/images/site/apple-touch-icon.png'), 'sizes' => '180x180', 'type' => 'image/png'],
    ];
}

$manifest = [
    'name'             => 'Southlake Floors TX',
    'short_name'       => 'Southlake Floors',
    'description'      => 'Expert hardwood, vinyl, tile, and laminate flooring installation across the Dallas–Fort Worth area.',
    'start_url'        => '/',
    'scope'            => '/',
    'display'          => 'standalone',
    'orientation'     => 'portrait',
    'background_color' => '#ffffff',
    'theme_color'      => '#b28333',
    'icons'            => $icons,
    'categories'       => ['business', 'home'],
    'lang'             => 'en-US',
];

echo json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
