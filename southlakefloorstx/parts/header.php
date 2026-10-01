<?php
// Site-wide logo + socials from settings (falls back to defaults).
$__logo = function_exists('setting') ? setting('logo_path', 'assets/images/logo-2.png') : 'assets/images/logo-2.png';
$__fb   = function_exists('setting') ? setting('social_facebook',  '') : '';
$__ig   = function_exists('setting') ? setting('social_instagram', '') : '';
$__tw   = function_exists('setting') ? setting('social_twitter',   '') : '';
$__yt   = function_exists('setting') ? setting('social_youtube',   '') : '';
$__phone   = function_exists('setting') ? setting('contact_phone',   '') : '';
$__address = function_exists('setting') ? setting('contact_address', '') : '';

// SEO defaults — pages can override by setting $seo before include.
$seo_defaults = [
    'title'       => 'Flooring Contractor Dallas–Fort Worth TX | Hardwood, Vinyl & Tile',
    'description' => 'Licensed flooring contractor serving Dallas, Fort Worth, Plano, Frisco, Keller, Grapevine & all DFW. Hardwood, LVP, tile, and laminate — free in-home estimates.',
    'og_image'    => $__logo,
    'og_type'     => 'website',
    'canonical'   => '',
    'jsonld'      => [], // extra JSON-LD blocks pages can inject
    'breadcrumbs' => [], // [['name'=>'Home','url'=>'/'], ...]
    'noindex'     => false,
];
$seo = array_merge($seo_defaults, array_filter(($seo ?? []), function ($v) { return $v !== null && $v !== ''; }));

/** Build a clean canonical URL — reconstructs pretty URL from router vars, strips tracking params. */
if (!function_exists('__canonical_for_request')) {
    function __canonical_for_request($base_url) {
        // Prefer reconstructing from the pretty-URL router variables so the canonical
        // always reflects /blog/slug not ?url=blog&puid=slug (which .htaccess rewrites).
        $requestUrl = isset($_GET['url']) ? trim((string)$_GET['url'], '/ ') : '';
        $SP         = isset($_GET['puid']) ? trim((string)$_GET['puid'], '/ ') : '';

        if ($requestUrl !== '') {
            // Home page aliases — canonical must always be the root URL.
            if (in_array($requestUrl, ['', '/', 'home', 'index'], true) && $SP === '') {
                return rtrim($base_url, '/') . '/';
            }
            $path = $requestUrl . ($SP !== '' ? '/' . $SP : '');
            // Pass through any non-tracking query params (e.g. ?cat= on gallery).
            $keep = [];
            foreach ($_GET as $k => $v) {
                if (in_array($k, ['url', 'puid'], true)) continue;
                if (preg_match('/^(utm_|fbclid$|gclid$|ref$|mc_)/i', $k)) continue;
                $keep[$k] = $v;
            }
            $qs = $keep ? '?' . http_build_query($keep) : '';
            return rtrim($base_url, '/') . '/' . ltrim($path, '/') . $qs;
        }

        // Fallback: build from REQUEST_URI (home page, direct PHP calls, etc.)
        $uri   = $_SERVER['REQUEST_URI'] ?? '/';
        $parts = parse_url($uri);
        $path  = $parts['path'] ?? '/';
        $baseParts = parse_url($base_url);
        $basePath  = $baseParts['path'] ?? '/';
        if ($basePath !== '/' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $q);
            foreach ($q as $k => $v) {
                if (in_array($k, ['url', 'puid'], true)) continue;
                if (preg_match('/^(utm_|fbclid$|gclid$|ref$|mc_)/i', $k)) continue;
                $query[$k] = $v;
            }
        }
        $qs = $query ? '?' . http_build_query($query) : '';
        return rtrim($base_url, '/') . '/' . ltrim($path, '/') . $qs;
    }
}

$canonical = $seo['canonical'] ?: __canonical_for_request($base_url ?? '/');
$og_image_url = $seo['og_image'];
if ($og_image_url && !preg_match('#^https?://#i', $og_image_url)) {
    $og_image_url = ($base_url ?? '') . ltrim($og_image_url, '/');
}

// ---------------------------------------------------------------------
// Structured data: global LocalBusiness / FlooringContractor + any
// additional blocks the page has supplied.
// ---------------------------------------------------------------------
$__sameAs = array_values(array_filter([$__fb, $__ig, $__tw, $__yt]));
$__ldBusiness = [
    '@context' => 'https://schema.org',
    '@type'    => ['LocalBusiness', 'HomeAndConstructionBusiness'],
    '@id'      => rtrim($base_url ?? '/', '/') . '/#business',
    'name'     => 'Southlake Floors TX',
    'url'      => $base_url ?? '/',
    'logo'     => $og_image_url ?: (rtrim($base_url ?? '/', '/') . '/assets/images/logo-2.png'),
    'image'    => $og_image_url ?: (rtrim($base_url ?? '/', '/') . '/assets/images/logo-2.png'),
    'description' => 'Hardwood, vinyl, tile, and laminate flooring installation across the Dallas–Fort Worth (DFW) area.',
    'priceRange'  => '$$',
    'areaServed'  => (function () {
        // Whole state of Texas + major metros + major cities across TX.
        // Using "State" catches all 1,200+ municipalities for Google's
        // local-service understanding without flooding the schema.
        $out = [
            ['@type' => 'State',              'name' => 'Texas'],
            ['@type' => 'AdministrativeArea', 'name' => 'Dallas–Fort Worth Metroplex'],
            ['@type' => 'AdministrativeArea', 'name' => 'Greater Houston'],
            ['@type' => 'AdministrativeArea', 'name' => 'Greater Austin'],
            ['@type' => 'AdministrativeArea', 'name' => 'Greater San Antonio'],
        ];
        $cities = [
            // DFW primary service area
            'Southlake','Keller','Grapevine','Colleyville','Westlake','Trophy Club','Roanoke','Flower Mound',
            'North Richland Hills','Hurst','Euless','Bedford','Haltom City','Watauga','Saginaw','White Settlement',
            'Benbrook','Burleson','Crowley','Mansfield','Arlington','Fort Worth','Dallas','Irving','Grand Prairie',
            'Plano','Frisco','McKinney','Allen','Richardson','Garland','Mesquite','Carrollton','Lewisville','Denton',
            'Coppell','Farmers Branch','Addison','The Colony','Little Elm','Prosper','Celina','Anna','Wylie','Sachse',
            'Rowlett','Rockwall','Heath','Forney','Terrell','DeSoto','Cedar Hill','Duncanville','Lancaster','Balch Springs',
            'Seagoville','Ennis','Waxahachie','Red Oak','Midlothian','Cleburne','Granbury','Weatherford','Aledo','Azle',
            // Houston metro
            'Houston','Sugar Land','Pearland','The Woodlands','Conroe','Katy','Cypress','Spring','Humble','Kingwood',
            'Atascocita','Friendswood','League City','Pasadena','Baytown','Missouri City','Rosenberg','Richmond','Stafford',
            'Texas City','Galveston',
            // San Antonio metro
            'San Antonio','New Braunfels','Schertz','Cibolo','Seguin','Converse','Live Oak','Universal City','Boerne',
            // Austin metro
            'Austin','Round Rock','Cedar Park','Leander','Georgetown','Pflugerville','Kyle','Buda','San Marcos','Lakeway','Hutto',
            // Other major Texas cities
            'El Paso','Corpus Christi','Laredo','Lubbock','Amarillo','Brownsville','McAllen','Edinburg','Pharr','Mission',
            'Harlingen','Weslaco','Del Rio','Killeen','Temple','Belton','Waco','Tyler','Longview','Marshall','Nacogdoches',
            'Lufkin','Texarkana','Paris','Abilene','San Angelo','Odessa','Midland','Wichita Falls','Sherman','Denison',
            'Beaumont','Port Arthur','Orange','Victoria','Bryan','College Station','Huntsville','Lake Jackson','Angleton',
        ];
        foreach ($cities as $c) $out[] = ['@type' => 'City', 'name' => $c];
        return $out;
    })(),
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress'   => '2001 Vista View Rd',
        'addressLocality' => 'Keller',
        'addressRegion'   => 'TX',
        'postalCode'      => '76262',
        'addressCountry'  => 'US',
    ],
    // GeoCoordinates for Keller, TX HQ — required for Google Maps + Local Pack.
    'geo' => [
        '@type'     => 'GeoCoordinates',
        'latitude'  => '32.9346',
        'longitude' => '-97.2289',
    ],
    'openingHoursSpecification' => [
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'opens'     => '09:00',
        'closes'    => '17:00',
    ],
    'currenciesAccepted' => 'USD',
    'paymentAccepted'    => 'Cash, Check, Credit Card',
    'slogan'             => 'Quality floors. Built to last.',
];
if ($__phone)   $__ldBusiness['telephone'] = $__phone;
if ($__address) $__ldBusiness['address']['streetAddress'] = $__address;
if ($__sameAs)  $__ldBusiness['sameAs'] = $__sameAs;

// AggregateRating + first 5 published reviews — pulled live from the
// `testimonials` table. Lets Google show ★★★★★ rich-result stars next to
// the site in search results.
if (!empty($pdo)) {
    try {
        $__aggr = $pdo->query("SELECT COUNT(*) AS c, AVG(rating) AS a FROM testimonials WHERE is_published = 1")->fetch();
        if ($__aggr && (int)$__aggr['c'] > 0) {
            $__ldBusiness['aggregateRating'] = [
                '@type'       => 'AggregateRating',
                'ratingValue' => (string)round((float)$__aggr['a'], 1),
                'reviewCount' => (int)$__aggr['c'],
                'bestRating'  => '5',
                'worstRating' => '1',
            ];
            $__revs = $pdo->query("SELECT name, location, rating, SUBSTRING_INDEX(quote, ' [ip:', 1) AS quote, review_date FROM testimonials WHERE is_published = 1 ORDER BY sort_order ASC, id DESC LIMIT 5")->fetchAll();
            if ($__revs) {
                $__ldBusiness['review'] = array_map(function ($r) {
                    // Reviews nested inside LocalBusiness must NOT include itemReviewed
                    // (Google treats it as invalid when the parent is already the subject).
                    $rev = [
                        '@type'        => 'Review',
                        'reviewRating' => [
                            '@type'       => 'Rating',
                            'ratingValue' => (string)(int)$r['rating'],
                            'bestRating'  => '5',
                            'worstRating' => '1',
                        ],
                        'author' => [
                            '@type' => 'Person',
                            'name'  => $r['name'],
                        ],
                        'reviewBody' => $r['quote'],
                    ];
                    if ($r['review_date']) $rev['datePublished'] = $r['review_date'];
                    return $rev;
                }, $__revs);
            }
        }
    } catch (Throwable $e) { /* table missing — skip */ }
}

$__ldWebsite = [
    '@context' => 'https://schema.org',
    '@type'    => 'WebSite',
    '@id'      => rtrim($base_url ?? '/', '/') . '/#website',
    'url'      => $base_url ?? '/',
    'name'     => 'Southlake Floors TX',
    'publisher' => ['@id' => rtrim($base_url ?? '/', '/') . '/#business'],
    'potentialAction' => [
        '@type'       => 'SearchAction',
        'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => rtrim($base_url ?? '/', '/') . '/blog?q={search_term_string}'],
        'query-input' => 'required name=search_term_string',
    ],
];

$__jsonldBlocks = [$__ldBusiness, $__ldWebsite];

if (!empty($seo['breadcrumbs']) && is_array($seo['breadcrumbs'])) {
    $__bcItems = [];
    foreach ($seo['breadcrumbs'] as $i => $bc) {
        $__bcItems[] = [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => (string)($bc['name'] ?? ''),
            'item'     => rtrim($base_url ?? '/', '/') . '/' . ltrim((string)($bc['url'] ?? ''), '/'),
        ];
    }
    $__jsonldBlocks[] = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $__bcItems,
    ];
}

if (!empty($seo['jsonld']) && is_array($seo['jsonld'])) {
    // Allow a single block or an array of blocks.
    if (isset($seo['jsonld']['@type']) || isset($seo['jsonld']['@context'])) {
        $__jsonldBlocks[] = $seo['jsonld'];
    } else {
        foreach ($seo['jsonld'] as $block) {
            if (is_array($block)) $__jsonldBlocks[] = $block;
        }
    }
}
?><!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <!-- Resolve all relative URLs from the site root, so links like `about`
         work the same from `/blog/{slug}` and `/projects/{slug}` detail pages. -->
    <base href="<?= htmlspecialchars($base_url ?? '/', ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($seo['title'], ENT_QUOTES, 'UTF-8') ?></title>

    <!-- SEO -->
    <meta name="description" content="<?= htmlspecialchars($seo['description'], ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= $seo['noindex'] ? 'noindex,nofollow' : 'index,follow,max-image-preview:large' ?>">
    <meta name="theme-color" content="#b28333">
    <link rel="canonical" href="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php
    // Search engine verification tokens — added to the Settings page.
    $__gsv = function_exists('setting') ? trim(setting('google_site_verification', '')) : '';
    $__bsv = function_exists('setting') ? trim(setting('bing_site_verification',   '')) : '';
    ?>
    <?php if ($__gsv): ?><meta name="google-site-verification" content="<?= htmlspecialchars($__gsv, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>
    <?php if ($__bsv): ?><meta name="msvalidate.01" content="<?= htmlspecialchars($__bsv, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="<?= htmlspecialchars($seo['og_type'], ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:site_name" content="Southlake Floors TX">
    <meta property="og:title" content="<?= htmlspecialchars($seo['title'], ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seo['description'], ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($og_image_url): ?><meta property="og:image" content="<?= htmlspecialchars($og_image_url, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($seo['title'], ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seo['description'], ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($og_image_url): ?><meta name="twitter:image" content="<?= htmlspecialchars($og_image_url, ENT_QUOTES, 'UTF-8') ?>"><?php endif; ?>

    <!-- Stylesheets -->
    <?php
    // On localhost we always force a fresh bust so the browser can never cache a stale asset.
    $__isLocal = isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);
    $__v = function ($rel) use ($__isLocal) {
        if ($__isLocal) return time();
        return @filemtime(__DIR__ . '/../' . $rel) ?: time();
    };
    ?>
    <?php
    // In production, load the pre-built bundle (1 request instead of 19).
    // On localhost we keep individual files for easier debugging.
    $__bundle = __DIR__ . '/../assets/css/bundle.min.css';
    $__useBundle = !$__isLocal && is_file($__bundle);
    if ($__useBundle): ?>
    <link href="<?= $base_url ?>assets/css/bundle.min.css?v=<?= @filemtime($__bundle) ?: time() ?>" rel="stylesheet">
    <!-- Override layer — always loaded after the bundle so theme tweaks
         (slider responsive, services swipe carousel, contact-card mobile,
         hover fixes, etc.) deploy instantly without rebuilding the bundle. -->
    <link href="<?= $base_url ?>assets/css/responsive.css?v=<?= $__v('assets/css/responsive.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/luxury-theme.css?v=<?= $__v('assets/css/luxury-theme.css') ?>" rel="stylesheet">
    <?php else: ?>
    <link href="<?= $base_url ?>assets/css/bootstrap.css?v=<?= $__v('assets/css/bootstrap.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/global.css?v=<?= $__v('assets/css/global.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/header.css?v=<?= $__v('assets/css/header.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/footer.css?v=<?= $__v('assets/css/footer.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/swiper.min.css?v=<?= $__v('assets/css/swiper.min.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/font-awesome.css?v=<?= $__v('assets/css/font-awesome.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/flaticon_fllopi-icons.css?v=<?= $__v('assets/css/flaticon_fllopi-icons.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/animate.css?v=<?= $__v('assets/css/animate.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/custom-animate.css?v=<?= $__v('assets/css/custom-animate.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/magnific-popup.css?v=<?= $__v('assets/css/magnific-popup.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/odometer-theme-default.css?v=<?= $__v('assets/css/odometer-theme-default.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/jquery-ui.css?v=<?= $__v('assets/css/jquery-ui.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/jquery.bootstrap-touchspin.css?v=<?= $__v('assets/css/jquery.bootstrap-touchspin.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/rtl-style.css?v=<?= $__v('assets/css/rtl-style.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/style.css?v=<?= $__v('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/responsive.css?v=<?= $__v('assets/css/responsive.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/contact-home.css?v=<?= $__v('assets/css/contact-home.css') ?>" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/luxury-theme.css?v=<?= $__v('assets/css/luxury-theme.css') ?>" rel="stylesheet">
    <?php endif; ?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-18124552163"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-18124552163');
</script>
    <!-- Color Switcher Mockup -->
    <link href="<?= $base_url ?>assets/css/color-switcher-design.css?v=<?= $__v('assets/css/color-switcher-design.css') ?>" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500&display=swap" rel="stylesheet">

    <?php
    // Preload the LCP image on the home page so the browser starts the
    // download in parallel with the HTML parse. Skipped for other pages.
    $__homeSlug = $_SERVER['REQUEST_URI'] ?? '';
    $__isHomePage = preg_match('#/(home)?(\?|$)#', $__homeSlug);
    if ($__isHomePage): ?>
    <link rel="preload" as="image" href="<?= $base_url ?>assets/images/main-slider/main1.webp" fetchpriority="high" imagesrcset="<?= $base_url ?>assets/images/main-slider/main1.webp">
    <?php endif; ?>

    <!-- Favicons + PWA -->
    <?php
    $__favCustom = function_exists('setting') ? trim((string)setting('favicon_path', '')) : '';
    if ($__favCustom):
        // Admin uploaded a custom favicon — let the browser scale it
        // everywhere (tab icon, apple-touch-icon, Android home-screen).
        $__favUrl = $base_url . ltrim($__favCustom, '/');
    ?>
    <link rel="icon"             href="<?= e($__favUrl) ?>" type="image/png">
    <link rel="shortcut icon"    href="<?= e($__favUrl) ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= e($__favUrl) ?>">
    <?php else: ?>
    <link rel="icon"          href="<?= $base_url ?>assets/images/site/favicon-32.png" sizes="32x32" type="image/png">
    <link rel="icon"          href="<?= $base_url ?>assets/images/site/favicon-64.png" sizes="64x64" type="image/png">
    <link rel="shortcut icon" href="<?= $base_url ?>assets/images/site/favicon-32.png" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $base_url ?>assets/images/site/apple-touch-icon.png">
    <link rel="mask-icon" href="<?= $base_url ?>assets/images/site/safari-pinned-tab.png" color="#b28333">
    <?php endif; ?>
    <link rel="manifest" href="<?= $base_url ?>manifest.webmanifest">
    <meta name="apple-mobile-web-app-title" content="Southlake Floors">
    <meta name="application-name" content="Southlake Floors TX">
    <meta name="msapplication-TileColor" content="#b28333">

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Structured data / JSON-LD -->
    <?php foreach ($__jsonldBlocks as $__block): ?>
    <script type="application/ld+json"><?= json_encode($__block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?></script>
    <?php endforeach; ?>

    <!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

    <?php
    // Google tag (gtag.js) — single loader for both GA4 and Google Ads.
    // GA4 ID comes from site settings; Ads ID is fixed.
    $__ga    = function_exists('setting') ? trim(setting('ga4_measurement_id', '')) : '';
    $__hasGa = $__ga && preg_match('/^G-[A-Z0-9]+$/i', $__ga);
    $__gaEsc = $__hasGa ? htmlspecialchars($__ga, ENT_QUOTES, 'UTF-8') : '';
    $__awId  = 'AW-18124552163';
    // Use GA4 ID as the primary loader when available, otherwise use the Ads ID.
    $__loadId = $__hasGa ? $__gaEsc : $__awId;
    ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= $__loadId ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        <?php if ($__hasGa): ?>
        gtag('config', '<?= $__gaEsc ?>');
        <?php endif; ?>
        gtag('config', '<?= $__awId ?>');
    </script>

</head>

<body>

    <div class="page-wrapper">
        <!-- Main Header / Header Style Three -->
        <header class="main-header header-style-three">
            <div class="header-style-three_image header-style-three_image--tiles"></div>
            <!-- Header Top -->

            <style>
            .header-top_mobile-rating { display: none; }

            @media (max-width: 767px) {
                /* Hide the entire top bar (socials + reviews + links) on mobile */
                .header-top { display: none !important; }
                .header-top_list--desktop { display: none !important; }

                /* Reset left-box to single clean row */
                .header-top .left-box {
                    display: flex !important;
                    flex-direction: row !important;
                    align-items: center !important;
                    justify-content: space-between !important;
                    width: 100%;
                    padding: 6px 0 !important;
                    gap: 0;
                }

                /* Social icons — compact row */
                .header_socials {
                    display: flex !important;
                    align-items: center;
                    gap: 14px;
                }
                .header_socials a {
                    font-size: 14px;
                    color: rgba(255,255,255,0.75) !important;
                    transition: color .15s;
                }
                .header_socials a:hover { color: #b28333 !important; }

                /* Rating pill — right side */
                /* Center the whole left-box content */
                .header-top .left-box {
                    flex-direction: column !important;
                    align-items: center !important;
                    width: 100%;
                    gap: 6px;
                    padding: 8px 0 !important;
                }
                .header_socials {
                    justify-content: center;
                }
                .header-top_mobile-rating {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 6px;
                }
                .htr__stars {
                    color: #f5c518;
                    font-size: 13px;
                    letter-spacing: 1.5px;
                    line-height: 1;
                }
                .htr__text {
                    color: rgba(255,255,255,0.88);
                    font-size: 11px;
                    font-weight: 600;
                    white-space: nowrap;
                    letter-spacing: 0.02em;
                }
            }
            </style>

            <!-- Header Lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="inner-container">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                            <div class="left-box d-flex align-items-center flex-wrap">
                                <!-- Logo Box -->
                                <div class="logo-box">
                                    <div class="logo"><a href="<?= $base_url ?>" aria-label="Southlake Floors TX — Home"><img src="<?= e(asset_url($__logo)) ?>" alt="Southlake Floors TX"
                                                width="170" height="70" style="max-width:170px;max-height:70px;width:auto;height:auto;object-fit:contain;display:block;transform:scale(1.3);transform-origin:left center"></a></div>
                                </div>
                                <!-- End Logo Box -->

                                <!-- Nav Outer -->
                                <div class="nav-outer">
                                    <!-- Main Menu -->
                                    <nav class="main-menu navbar-expand-md">
                                        <div class="navbar-header">
                                            <!-- Toggle Button -->
                                            <button class="navbar-toggler" type="button" data-toggle="collapse"
                                                data-target="#navbarSupportedContent"
                                                aria-controls="navbarSupportedContent" aria-expanded="false"
                                                aria-label="Toggle navigation">
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                                <span class="icon-bar"></span>
                                            </button>
                                        </div>

                                        <div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                                            <ul class="navigation clearfix">
                                                <li><a href="home">Home</a>

                                                </li>
                                             
                                                <li><a href="flooringservices">Flooring Services</a></li>
                                                         <li class="dropdown"><a href="#">countertops</a>
                                                    <ul>
                                                        <li><a href="Inventory">Inventory</a></li>
                                                        <li><a href="Granitecountertops">Granite Countertops</a></li>
                                                       
                                                    
                                                    
                                                    </ul>
                                                </li>
                                                <li><a href="services/hardwood-flooring-installation">Hardwood</a></li>
                                                <li><a href="services/luxury-vinyl-plank-installation">LVP</a></li>
                                                <li><a href="services/tile-and-stone-flooring">Tile</a></li>
                                                <li><a href="services/laminate-flooring-installation">Laminate</a></li>
                                                <li><a href="projectsgallery">Inspiration Center</a></li>
                                                <li><a href="blog">Blog</a></li>
                                            
                                                <li class="dropdown"><a href="#">Pages</a>
                                                    <ul>
                                                           <li><a href="about">About us</a>

                                                </li>
                                                       
                                                        <li><a href="faq">FAQ</a></li>
                                                    
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                                <!-- End Nav Outer -->

                            </div>

                            <!-- Outer Box -->
                            <div class="outer-box d-flex align-items-center flex-wrap">

                                <!-- Admin Login -->

                                <!-- Header Button Box -->
                                <div class="header_button-box">
                                    <a href="contact" class="theme-btn btn-style-one">
                                        <span class="btn-wrap">
                                            <span class="text-one">Offer</span>
                                            <span class="text-two">Offer &rarr;</span>
                                        </span>
                                    </a>
                                </div>
                                <!-- Mobile Navigation Toggler -->
                                <div class="mobile-nav-toggler"><span class="icon flaticon-menu"></span></div>
                            </div>
                            <!-- End Outer Box -->

                        </div>
                    </div>
                </div>
            </div>
            <!-- End Header Lower -->

            <!-- Mobile Menu  -->
            <div class="mobile-menu">
                <div class="menu-backdrop"></div>
                <div class="close-btn"><span class="icon flaticon-close"></span></div>

                <nav class="menu-box">
                    <div class="nav-logo"><a href="<?= $base_url ?>" aria-label="Southlake Floors TX — Home"><img src="<?= e(asset_url($__logo)) ?>" alt="Southlake Floors TX" width="170" height="70" style="max-width:170px;max-height:70px;width:auto;height:auto;object-fit:contain;display:block;transform:scale(1.3);transform-origin:left center"></a>
                    </div>
                    <div class="menu-outer">
                        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                    </div>
                </nav>
            </div>
            <!-- End Mobile Menu -->

        </header>
        <!-- End Main Header -->
