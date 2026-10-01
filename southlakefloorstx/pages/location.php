<?php
// ---------------------------------------------------------------------
// City landing page. Renders /flooring-southlake, /flooring-keller, etc.
// Each city has hand-crafted local content for local SEO + a unique
// LocalBusiness schema entry scoped to that city's area.
// ---------------------------------------------------------------------

// Derive city slug from the route name (e.g. "flooring-southlake" → "southlake").
$__route = (string)($_GET['url'] ?? '');
$slug = '';
if (preg_match('#^flooring-([a-z-]+)$#i', $__route, $m)) {
    $slug = strtolower($m[1]);
}
if ($slug === '' && !empty($SP)) $slug = strtolower(trim((string)$SP));
if ($slug === '' && !empty($_GET['city'])) $slug = strtolower(trim((string)$_GET['city']));

// City catalog — each entry powers a dedicated landing page.
$CITY_DATA = [
    'southlake' => [
        'slug'        => 'southlake',
        'name'        => 'Southlake',
        'fullName'    => 'Southlake, TX',
        'lat'         => 32.9412,
        'lng'         => -97.1342,
        'zip'         => '76092',
        'tagline'     => 'Premium flooring for Southlake\'s luxury custom homes',
        'population'  => '32,000',
        'neighborhoods' => ['Carillon', 'Estes Park', 'Vaquero', 'Stone Lakes', 'Timarron', 'Monticello', 'Versailles'],
        'schools'     => 'Carroll Independent School District (CISD) — consistently ranked among the top public school systems in Texas.',
        'landmarks'   => 'Southlake Town Square · Bicentennial Park · Carroll High School · Gateway Church',
        'building_styles' => 'Southlake homes lean luxury custom: 4,000+ sq ft floor plans, dramatic two-story foyers, expansive open-concept kitchens that flow into family rooms, and master suites on the main floor. Wide-plank European white oak hardwood and large-format porcelain tile dominate this market.',
        'climate'     => 'Like the rest of DFW, Southlake gets hot, humid summers (95°F+) and mild winters with occasional ice storms. Indoor humidity swings between 30–60% year-round, which is why we recommend whole-home humidifiers paired with engineered hardwood for any wide-plank install over 5".',
        'project_count' => '180+',
    ],
    'keller' => [
        'slug'        => 'keller',
        'name'        => 'Keller',
        'fullName'    => 'Keller, TX',
        'lat'         => 32.9346,
        'lng'         => -97.2289,
        'zip'         => '76244',
        'tagline'     => 'Trusted flooring contractor for Keller families',
        'population'  => '46,000',
        'neighborhoods' => ['Hidden Lakes', 'Saddlebrook Estates', 'Bear Creek Estates', 'The Highlands', 'Lakeview', 'Skyline Heights', 'Chase Oaks'],
        'schools'     => 'Keller Independent School District (KISD) — serves Keller, Watauga, Colleyville, and parts of Fort Worth with 42 campuses.',
        'landmarks'   => 'Keller Town Hall · Keller Pointe · Bear Creek Park · Old Town Keller · The Marq',
        'building_styles' => 'Keller is family-first suburbia. Most homes are 2,500–4,000 sq ft, two-story brick traditionals built between 1995–2015. Common floor renovations: replace original carpet with luxury vinyl plank in main living areas, refresh worn-out tile in kitchens, and refinish or replace 20-year-old engineered hardwood.',
        'climate'     => 'Same DFW climate profile — hot summers, mild winters. Keller homeowners deal more with foundation movement on expansive clay soil; we always check subfloor levelness before any hardwood install in this area.',
        'project_count' => '220+',
    ],
    'grapevine' => [
        'slug'        => 'grapevine',
        'name'        => 'Grapevine',
        'fullName'    => 'Grapevine, TX',
        'lat'         => 32.9343,
        'lng'         => -97.0781,
        'zip'         => '76051',
        'tagline'     => 'Flooring installation for Grapevine homes & businesses',
        'population'  => '52,000',
        'neighborhoods' => ['Historic Main Street', 'Silver Lake Estates', 'Bear Creek', 'Glade Crossing', 'Stonebridge', 'Highland Meadow'],
        'schools'     => 'Grapevine-Colleyville Independent School District (GCISD) — known for its dual-language and STEM programs.',
        'landmarks'   => 'Grapevine Mills · Historic Main Street · Lake Grapevine · Gaylord Texan · DFW Airport',
        'building_styles' => 'Grapevine has a wider mix than its neighbors — historic homes near downtown (some pre-1970), suburban builds from the 80s–2000s, and newer luxury developments near the lake. Refinishing original 50-year-old red oak is common, alongside porcelain tile installs in modern lakeside homes.',
        'climate'     => 'Grapevine homes near Lake Grapevine get higher seasonal humidity. We recommend tile or LVP for ground-floor installs in low-elevation properties; hardwood works well for second floors and elevated lots.',
        'project_count' => '160+',
    ],
    'colleyville' => [
        'slug'        => 'colleyville',
        'name'        => 'Colleyville',
        'fullName'    => 'Colleyville, TX',
        'lat'         => 32.8807,
        'lng'         => -97.1550,
        'zip'         => '76034',
        'tagline'     => 'Luxury flooring for Colleyville custom homes',
        'population'  => '26,000',
        'neighborhoods' => ['Whittier Heights', 'Alta Vista', 'Heritage Glen', 'Glade Park', 'The Woodlands of Colleyville', 'Riverwalk'],
        'schools'     => 'Grapevine-Colleyville Independent School District (GCISD) — Colleyville Heritage High School consistently ranks in Texas\'s top 50.',
        'landmarks'   => 'Colleyville Center · McPherson Park · Bransford Park · Town Center',
        'building_styles' => 'Colleyville is one of the smaller, wealthier DFW suburbs — heavy on 5,000+ sq ft custom estates with 1+ acre lots. Standard finishes here are wide-plank European oak (8–10" planks), large-format porcelain (24×48), and natural stone in foyers. Master bath remodels with marble or quartzite are a major service line in this market.',
        'climate'     => 'Same DFW summer heat + humidity, but Colleyville\'s mature tree canopy on most lots reduces heat exposure on slabs. Foundations in older sections (pre-2000) often need leveling before any hardwood install.',
        'project_count' => '90+',
    ],
];

$city = $CITY_DATA[$slug] ?? null;
if (!$city) {
    http_response_code(404);
    $seo = ['title' => 'City Not Found | Southlake Floors TX'];
    include __DIR__ . '/404.php';
    return;
}

$site = rtrim($base_url ?? '/', '/');
$pageUrl = $site . '/flooring-' . $city['slug'];

// Pull live services + a recent local testimonial (if any matches city).
$services = [];
$cityTestimonial = null;
if (!empty($pdo)) {
    try {
        $services = $pdo->query("SELECT title, slug, short_description, featured_thumb FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 8")->fetchAll();
    } catch (Throwable $e) {}
    try {
        $stmt = $pdo->prepare("SELECT name, location, rating, quote, service FROM testimonials WHERE is_published = 1 AND location LIKE :loc ORDER BY id DESC LIMIT 1");
        $stmt->execute([':loc' => '%' . $city['name'] . '%']);
        $cityTestimonial = $stmt->fetch();
    } catch (Throwable $e) {}
}

$__cPhone   = function_exists('setting') ? setting('contact_phone',   '') : '';
$__cEmail   = function_exists('setting') ? setting('contact_email',   'southlakefloorstx@gmail.com') : 'southlakefloorstx@gmail.com';
$__telHref  = function_exists('tel_href') ? tel_href($__cPhone) : $__cPhone;

$seo = [
    'title'       => 'Flooring Contractor ' . $city['fullName'] . ' | Southlake Floors — 20+ Yrs',
    'description' => 'Premium hardwood, vinyl plank, tile, and laminate flooring installation in ' . $city['fullName'] . '. Family-owned, 20+ years experience. Free in-home estimate.',
    'keywords'    => 'flooring ' . $city['name'] . ', flooring contractor ' . $city['name'] . ' TX, hardwood ' . $city['name'] . ', tile ' . $city['name'] . ', LVP ' . $city['name'] . ', ' . $city['name'] . ' floor installer',
    'og_image'    => 'assets/images/main-slider/main1.webp',
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => ''],
        ['name' => $city['name'] . ' Flooring', 'url' => 'flooring-' . $city['slug']],
    ],
    'jsonld' => [
        // 1) WebPage scoped to this city
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'WebPage',
            '@id'        => $pageUrl . '#webpage',
            'url'        => $pageUrl,
            'name'       => 'Flooring Contractor ' . $city['fullName'],
            'description'=> 'Hardwood, vinyl, tile, and laminate flooring installation in ' . $city['fullName'] . '.',
            'isPartOf'   => ['@id' => $site . '/#website'],
            'about'      => ['@id' => $site . '/#business'],
            'inLanguage' => 'en-US',
        ],
        // 2) LocalBusiness scoped to this city (with geo coordinates)
        [
            '@context'    => 'https://schema.org',
            '@type'       => ['LocalBusiness', 'HomeAndConstructionBusiness'],
            '@id'         => $pageUrl . '#localbusiness',
            'name'        => 'Southlake Floors TX — ' . $city['name'],
            'description' => 'Flooring installation in ' . $city['fullName'] . ' — hardwood, vinyl, tile, laminate. ' . $city['project_count'] . ' projects completed locally.',
            'url'         => $pageUrl,
            'telephone'   => $__cPhone,
            'priceRange'  => '$$',
            'address' => [
                '@type'           => 'PostalAddress',
                'addressLocality' => $city['name'],
                'addressRegion'   => 'TX',
                'postalCode'      => $city['zip'],
                'addressCountry'  => 'US',
            ],
            'geo'         => ['@type' => 'GeoCoordinates', 'latitude' => (string)$city['lat'], 'longitude' => (string)$city['lng']],
            'areaServed'  => ['@type' => 'City', 'name' => $city['fullName']],
            'parentOrganization' => ['@id' => $site . '/#business'],
        ],
    ],
];
?>

<style>
/* Intro panel under the standard page-title hero */
.city-intro { padding: 50px 24px 0; max-width: 1170px; margin: 0 auto; text-align: center; }
.city-intro__lead { font-size: 17px; line-height: 1.7; color: #404040; max-width: 720px; margin: 0 auto 26px; }
.city-intro__lead strong { color: #0d0d0d; }
.city-intro__actions { display: flex; flex-wrap: wrap; gap: 14px; justify-content: center; }
.city-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 26px;
    border-radius: 999px;
    font-size: 14.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s, color 0.15s, transform 0.15s;
}
.city-btn--primary { background: #b28333; color: #fff; }
.city-btn--primary:hover { background: #95702c; color: #fff; transform: translateY(-1px); }
.city-btn--ghost { background: #fff; color: #0d0d0d; border: 1.5px solid #ece5d6; }
.city-btn--ghost:hover { background: #faf6ed; color: #95702c; border-color: #b28333; }

.city-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 18px;
    margin: 36px auto 0;
    max-width: 1100px;
}
.city-stat {
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 14px;
    padding: 22px 18px;
    text-align: center;
    transition: border-color 0.15s, transform 0.15s, box-shadow 0.15s;
}
.city-stat:hover { border-color: #d6c8a0; transform: translateY(-2px); box-shadow: 0 14px 28px rgba(13,13,13,0.05); }
.city-stat__num { display: block; font-size: 28px; font-weight: 800; color: #b28333; letter-spacing: -0.02em; }
.city-stat__lbl { display: block; font-size: 12.5px; color: #6a6a6a; margin-top: 4px; }

.city-wrap { max-width: 1170px; margin: 0 auto 80px; padding: 0 24px; }

.city-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
    align-items: flex-start;
}
@media (max-width: 900px) {
    .city-grid { grid-template-columns: 1fr; gap: 32px; }
}

.city-content h2 {
    margin: 0 0 14px;
    color: #0d0d0d;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.005em;
}
.city-content h3 { margin: 30px 0 12px; color: #0d0d0d; font-size: 19px; font-weight: 700; }
.city-content p { margin: 0 0 18px; color: #404040; font-size: 16px; line-height: 1.75; }
.city-content ul { margin: 0 0 22px; padding-left: 22px; color: #404040; font-size: 15.5px; line-height: 1.7; }
.city-content li { margin-bottom: 6px; }

.city-side {
    background: #faf6ed;
    border: 1px solid #ece5d6;
    border-radius: 14px;
    padding: 28px 26px;
    position: sticky;
    top: 110px;
}
.city-side h3 {
    margin: 0 0 14px;
    color: #0d0d0d;
    font-size: 18px;
    font-weight: 700;
}
.city-side ul { list-style: none; margin: 0; padding: 0; }
.city-side li { display: flex; gap: 10px; padding: 10px 0; border-bottom: 1px solid #ece5d6; font-size: 14px; color: #404040; }
.city-side li:last-child { border-bottom: none; }
.city-side li i { color: #b28333; font-size: 14px; flex: none; margin-top: 2px; }
.city-side .city-btn { width: 100%; justify-content: center; margin-top: 16px; padding: 12px 20px; }

.city-services { margin-top: 70px; }
.city-services h2 { text-align: center; margin: 0 0 12px; color: #0d0d0d; font-size: 28px; font-weight: 700; letter-spacing: -0.005em; }
.city-services__sub { text-align: center; margin: 0 auto 32px; color: #6a6a6a; font-size: 15.5px; max-width: 600px; }
.city-services__grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 18px;
}
.city-svc-card {
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 12px;
    padding: 22px 22px 20px;
    text-decoration: none;
    color: inherit;
    transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
}
.city-svc-card:hover {
    transform: translateY(-3px);
    border-color: #d6c8a0;
    box-shadow: 0 14px 28px rgba(13,13,13,0.07);
    color: inherit;
}
.city-svc-card h3 { margin: 0 0 6px; color: #0d0d0d; font-size: 16px; font-weight: 700; line-height: 1.4; }
.city-svc-card p { margin: 0 0 12px; font-size: 14px; line-height: 1.55; color: #5a5a5a; }
.city-svc-card .arrow { color: #95702c; font-size: 13px; font-weight: 600; }

.city-trust {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 14px;
    margin: 50px 0;
    padding: 28px;
    background: #faf6ed;
    border: 1px solid #ece5d6;
    border-radius: 14px;
}
.city-trust__item { text-align: center; }
.city-trust__item i { font-size: 22px; color: #b28333; margin-bottom: 8px; display: block; }
.city-trust__item strong { display: block; color: #0d0d0d; font-size: 14.5px; font-weight: 700; }
.city-trust__item span { display: block; font-size: 12.5px; color: #6a6a6a; margin-top: 2px; }

.city-tt {
    margin: 50px 0;
    padding: 32px 36px;
    background: linear-gradient(135deg, #0d0d0d 0%, #1f1f1f 100%);
    color: #fff;
    border-radius: 14px;
    position: relative;
    overflow: hidden;
}
.city-tt::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 240px;
    height: 240px;
    background: radial-gradient(closest-side, rgba(178,131,51,0.25), transparent 70%);
}
.city-tt__inner { position: relative; z-index: 1; }
.city-tt__stars { color: #f5d9a8; letter-spacing: 2px; font-size: 14px; margin-bottom: 12px; }
.city-tt__quote { margin: 0 0 16px; font-size: 18px; font-style: italic; line-height: 1.6; max-width: 800px; }
.city-tt__author { font-size: 14px; color: rgba(255,255,255,0.75); }
.city-tt__author strong { color: #fff; font-weight: 700; }

@media (max-width: 700px) {
    .city-hero { min-height: 380px; margin-bottom: 40px; }
    .city-hero__inner { padding: 60px 16px; }
    .city-wrap { margin-bottom: 50px; padding: 0 16px; }
    .city-side { position: static; }
    .city-tt { padding: 24px 22px; }
    .city-tt__quote { font-size: 16px; }
}
</style>

<!-- Page Title — uses the site's standard hero so it sits below the sticky header -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>Flooring Installation in <?= e($city['fullName']) ?> — Hardwood, LVP &amp; Tile</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li><a href="<?= e($base_url) ?>service-areas">Service Areas</a></li>
            <li><?= e($city['name']) ?>, TX</li>
        </ul>
    </div>
</section>

<!-- Intro: tagline + CTA buttons + 4 stat cards -->
<section class="city-intro">
    <p class="city-intro__lead">
        <strong><?= e($city['tagline']) ?>.</strong> Family-owned, licensed, and trusted by <?= e($city['name']) ?> homeowners — <strong><?= e($city['project_count']) ?> projects</strong> completed in this market.
    </p>
    <div class="city-intro__actions">
        <a class="city-btn city-btn--primary" href="<?= e($base_url) ?>contact">
            <i class="fa-solid fa-clipboard-check"></i> Get a Free Estimate
        </a>
        <?php if ($__cPhone): ?>
        <a class="city-btn city-btn--ghost" href="tel:<?= e($__telHref) ?>">
            <i class="fa-solid fa-phone"></i> <?= e($__cPhone) ?>
        </a>
        <?php endif; ?>
    </div>

    <div class="city-stats">
        <div class="city-stat">
            <span class="city-stat__num"><?= e($city['project_count']) ?></span>
            <span class="city-stat__lbl">Projects in <?= e($city['name']) ?></span>
        </div>
        <div class="city-stat">
            <span class="city-stat__num">20+</span>
            <span class="city-stat__lbl">Years experience</span>
        </div>
        <div class="city-stat">
            <span class="city-stat__num">21</span>
            <span class="city-stat__lbl">Flooring services</span>
        </div>
        <div class="city-stat">
            <span class="city-stat__num">Free</span>
            <span class="city-stat__lbl">In-home estimate</span>
        </div>
    </div>
</section>

<div class="city-wrap">
    <div class="city-grid">
        <div class="city-content">
            <h2>Why <?= e($city['name']) ?> homeowners choose Southlake Floors TX</h2>
            <p>
                Southlake Floors TX is a family-owned, licensed flooring contractor based locally in Keller — just minutes from <?= e($city['name']) ?>. With over 20 years of installation experience and <?= e($city['project_count']) ?> completed projects in the <?= e($city['name']) ?> market alone, we know exactly how homes in this part of DFW are built and what flooring choices last.
            </p>

            <h3>Building styles in <?= e($city['name']) ?></h3>
            <p><?= e($city['building_styles']) ?></p>

            <h3>Climate & subfloor considerations</h3>
            <p><?= e($city['climate']) ?></p>

            <h3>Local context</h3>
            <ul>
                <li><strong>Population:</strong> <?= e($city['population']) ?></li>
                <li><strong>School district:</strong> <?= e($city['schools']) ?></li>
                <li><strong>Notable spots:</strong> <?= e($city['landmarks']) ?></li>
                <li><strong>Neighborhoods we serve:</strong> <?= e(implode(', ', $city['neighborhoods'])) ?></li>
            </ul>

            <h3>Our process for every <?= e($city['name']) ?> install</h3>
            <ul>
                <li>Free in-home consultation — we measure, check subfloor condition, and review samples in your actual lighting.</li>
                <li>Fixed-price written quote — no surprises, no hidden fees.</li>
                <li>Material delivery 48–72 hours before install for proper acclimation to <?= e($city['name']) ?>'s indoor humidity.</li>
                <li>Professional installation by full-time employees (not subcontractors).</li>
                <li>Walk-through and 1-year workmanship warranty.</li>
            </ul>
        </div>

        <aside class="city-side mt-3">
            <h3><i class="fa-solid fa-bolt" style="color:#b28333"></i> Quick Facts</h3>
            <ul>
                <li><i class="fa-solid fa-circle-check"></i> Licensed &amp; insured contractor</li>
                <li><i class="fa-solid fa-circle-check"></i> Family-owned, 20+ years experience</li>
                <li><i class="fa-solid fa-circle-check"></i> <?= e($city['project_count']) ?> projects in <?= e($city['name']) ?></li>
                <li><i class="fa-solid fa-circle-check"></i> Free in-home estimates</li>
                <li><i class="fa-solid fa-circle-check"></i> Fixed-price written quotes</li>
                <li><i class="fa-solid fa-circle-check"></i> 1-year workmanship warranty</li>
                <li><i class="fa-solid fa-circle-check"></i> Mon–Sat · 9 AM – 5 PM</li>
            </ul>
            <a class="city-btn city-btn--primary" href="<?= e($base_url) ?>contact">
                Get my free quote <i class="fa-solid fa-arrow-right"></i>
            </a>
        </aside>
    </div>

    <!-- Trust badges -->
    <div class="city-trust">
        <div class="city-trust__item">
            <i class="fa-solid fa-id-badge"></i>
            <strong>Licensed</strong>
            <span>Texas contractor</span>
        </div>
        <div class="city-trust__item">
            <i class="fa-solid fa-shield-halved"></i>
            <strong>Insured</strong>
            <span>Full coverage</span>
        </div>
        <div class="city-trust__item">
            <i class="fa-solid fa-medal"></i>
            <strong>20+ Years</strong>
            <span>Experience</span>
        </div>
        <div class="city-trust__item">
            <i class="fa-solid fa-house-chimney"></i>
            <strong>Family-Owned</strong>
            <span>Local DFW</span>
        </div>
        <div class="city-trust__item">
            <i class="fa-solid fa-handshake"></i>
            <strong>Fixed Pricing</strong>
            <span>No surprises</span>
        </div>
    </div>

    <!-- Services -->
    <?php if ($services): ?>
    <div class="city-services">
        <h2>Flooring services we install in <?= e($city['name']) ?></h2>
        <p class="city-services__sub">Every service available at every <?= e($city['name']) ?> address. Click any service for details and FAQs.</p>
        <div class="city-services__grid">
            <?php foreach ($services as $s): ?>
            <a class="city-svc-card" href="<?= e($base_url) ?>services/<?= e($s['slug']) ?>">
                <h3><?= e($s['title']) ?></h3>
                <?php if (!empty($s['short_description'])): ?>
                <p><?= e(mb_strimwidth($s['short_description'], 0, 110, '…')) ?></p>
                <?php endif; ?>
                <span class="arrow">View service <i class="fa-solid fa-arrow-right"></i></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Testimonial (if any matches city) -->
    <?php if ($cityTestimonial): ?>
    <div class="city-tt">
        <div class="city-tt__inner">
            <div class="city-tt__stars">
                <?php for ($i = 0; $i < (int)$cityTestimonial['rating']; $i++ ): ?>★<?php endfor; ?>
            </div>
            <p class="city-tt__quote  text-light">"<?= e($cityTestimonial['quote']) ?>"</p>
            <p class="city-tt__author">
                <strong><?= e($cityTestimonial['name']) ?></strong> · <?= e($cityTestimonial['location']) ?>
                <?php if ($cityTestimonial['service']): ?> · <?= e($cityTestimonial['service']) ?><?php endif; ?>
            </p>
        </div>
    </div>
    <?php endif; ?>
</div>
