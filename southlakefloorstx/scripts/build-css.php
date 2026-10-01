<?php
/**
 * Build a concatenated + lightly-minified CSS bundle.
 *
 *   php scripts/build-css.php
 *
 * Output: assets/css/bundle.min.css
 * Run this after editing any source CSS (or during deploy).
 */

$PROJECT = realpath(__DIR__ . '/..');
$srcDir  = $PROJECT . '/assets/css';
$out     = $srcDir . '/bundle.min.css';

// Order matches parts/header.php (precedence matters — luxury-theme last).
$files = [
    'bootstrap.css',
    'global.css',
    'header.css',
    'footer.css',
    'swiper.min.css',
    'font-awesome.css',
    'flaticon_fllopi-icons.css',
    'animate.css',
    'custom-animate.css',
    'magnific-popup.css',
    'odometer-theme-default.css',
    'jquery-ui.css',
    'jquery.bootstrap-touchspin.css',
    'rtl-style.css',
    'style.css',
    'responsive.css',
    'contact-home.css',
    'luxury-theme.css',
    'color-switcher-design.css',
];

function minify_css(string $css): string {
    // Kill /* comments */ except /*! important ones */
    $css = preg_replace('#/\*(?!!)[\s\S]*?\*/#', '', $css);
    // Collapse whitespace runs
    $css = preg_replace('/\s+/', ' ', $css);
    // Trim space around common delimiters
    $css = preg_replace('/\s*([{};:,>~+])\s*/', '$1', $css);
    // Strip trailing semicolon before }
    $css = str_replace(';}', '}', $css);
    return trim($css);
}

$combined = "/* Southlake Floors TX — bundled CSS. Built " . date('c') . " */\n";
foreach ($files as $rel) {
    $path = $srcDir . '/' . $rel;
    if (!is_file($path)) { fwrite(STDERR, "  SKIP (missing): $rel\n"); continue; }
    $css = file_get_contents($path);
    // Already-minified files don't need further work, just preserve them.
    $mini = (strpos($rel, '.min.') !== false) ? $css : minify_css($css);
    $combined .= "\n/* === {$rel} === */\n" . $mini . "\n";
}

file_put_contents($out, $combined);
$bytes = filesize($out);
echo "Wrote " . basename($out) . " — " . round($bytes/1024, 1) . " KB (gzip ≈ " . round(strlen(gzencode($combined))/1024, 1) . " KB)\n";
