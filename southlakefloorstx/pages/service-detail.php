<?php
// Service detail page. Loaded by index.php for /services/{slug}.
$slug = isset($SP) ? trim((string)$SP) : '';

$service = null;
if ($slug !== '') {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE slug = :s AND is_published = 1 LIMIT 1");
    $stmt->execute([':s' => $slug]);
    $service = $stmt->fetch();
}
if (!$service) {
    // Fall back to the first published service so the page still renders.
    $service = $pdo->query("SELECT * FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 1")->fetch();
}

$all = $pdo->query("SELECT slug, title FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();

$decode = function ($json) {
    if (!$json) return [];
    $d = json_decode($json, true);
    return is_array($d) ? $d : [];
};
$points    = $service ? $decode($service['points'])    : [];
$accordion = $service ? $decode($service['accordion']) : [];

$heroImg = ($service && $service['featured_image']) ? $service['featured_image'] : 'assets/images/resource/service-20.jpg';
$title   = $service['title']             ?? 'Service';
$desc    = $service['description']       ?? '';
$shortD  = $service['short_description'] ?? '';

$__svcUrl = rtrim($base_url ?? '/', '/') . '/services/' . rawurlencode($service['slug'] ?? '');
$__heroAbs = preg_match('#^https?://#i', $heroImg) ? $heroImg : rtrim($base_url ?? '/', '/') . '/' . ltrim($heroImg, '/');
$__svcDesc = ($service['meta_description'] ?? '') ?: ($shortD ?: excerpt_of($desc, 160));

// ---- Smart per-service content (pricing + brands + DFW notes) ----------
// Picks values based on the service slug/title so each page has unique,
// SEO-rich content blocks without manual editing per service.
$__slugLower  = strtolower($service['slug'] ?? '');
$__titleLower = strtolower($title);

// Admin-provided overrides take priority. If any of price_low/high/note
// is filled in the CMS, we use the admin values; otherwise we fall back
// to the smart category-based auto-detection below.
$__adminLow   = trim((string)($service['price_low']        ?? ''));
$__adminHigh  = trim((string)($service['price_high']       ?? ''));
$__adminUnit  = trim((string)($service['price_unit']       ?? 'per sq ft')) ?: 'per sq ft';
$__adminNote  = trim((string)($service['price_note']       ?? ''));
$__adminBrnd  = trim((string)($service['materials_brands'] ?? ''));

$__priceData = (function () use ($__slugLower, $__titleLower) {
    // Cheapest → most expensive flooring categories. Prices are installed,
    // per square foot, mid-2026 DFW market rates.
    if (strpos($__slugLower, 'laminate') !== false)
        return ['low' => '$3', 'high' => '$7',  'note' => 'Laminate is one of the most affordable durable floors. Most DFW projects come in at $4–$5/sq ft installed.'];
    if (strpos($__slugLower, 'vinyl') !== false || strpos($__titleLower, 'lvp') !== false)
        return ['low' => '$4', 'high' => '$10', 'note' => 'Quality LVP installs typically run $6–$8/sq ft installed in DFW. Premium 20-mil wear-layer products push toward $9–$10.'];
    if (strpos($__slugLower, 'epoxy') !== false || strpos($__slugLower, 'concrete') !== false)
        return ['low' => '$5', 'high' => '$12', 'note' => 'Garage-floor epoxy ranges $5–$8/sq ft. Decorative metallic and full flake systems run $9–$12/sq ft.'];
    if (strpos($__slugLower, 'tile') !== false || strpos($__slugLower, 'stone') !== false || strpos($__slugLower, 'grout') !== false || strpos($__slugLower, 'backsplash') !== false || strpos($__slugLower, 'shower') !== false || strpos($__slugLower, 'bathroom') !== false)
        return ['low' => '$8', 'high' => '$18', 'note' => 'Standard 12×24 porcelain runs $9–$12/sq ft installed. Large-format (24×48) and natural stone push $14–$18.'];
    if (strpos($__slugLower, 'marble') !== false)
        return ['low' => '$15', 'high' => '$30', 'note' => 'Marble is a premium tier. Carrara and Calacatta installs run $18–$25/sq ft, with rare slabs reaching $30+.'];
    if (strpos($__slugLower, 'refinish') !== false || strpos($__slugLower, 'sanding') !== false || strpos($__slugLower, 'staining') !== false)
        return ['low' => '$3', 'high' => '$7', 'note' => 'Sand + recoat starts around $3/sq ft. Full sand, custom stain, and 3-coat polyurethane runs $5–$7/sq ft.'];
    if (strpos($__slugLower, 'engineered') !== false)
        return ['low' => '$6', 'high' => '$14', 'note' => 'Engineered hardwood starts at $7/sq ft installed. Wide-plank European white oak with rift-and-quartered grain runs $11–$14.'];
    if (strpos($__slugLower, 'hand-scraped') !== false || strpos($__slugLower, 'patterned') !== false)
        return ['low' => '$8', 'high' => '$16', 'note' => 'Hand-scraped and patterned (herringbone, chevron) installs include extra labor. Budget $10–$14/sq ft for premium materials.'];
    if (strpos($__slugLower, 'stair') !== false)
        return ['low' => '$120', 'high' => '$350', 'note' => 'Per stair tread, including riser, finish, and labor. Solid hardwood $180–$250/tread; refinishing $120–$180.'];
    if (strpos($__slugLower, 'commercial') !== false)
        return ['low' => '$5', 'high' => '$15', 'note' => 'Volume pricing for commercial and multi-family — contact us for a per-project quote.'];
    if (strpos($__slugLower, 'outdoor') !== false || strpos($__slugLower, 'paver') !== false || strpos($__slugLower, 'brick') !== false)
        return ['low' => '$10', 'high' => '$22', 'note' => 'Brick pavers and outdoor stone include site prep and base preparation; budget $14–$18/sq ft for standard installs.'];
    if (strpos($__slugLower, 'repair') !== false || strpos($__slugLower, 'subfloor') !== false)
        return ['low' => '$200', 'high' => '$2,500', 'note' => 'Per repair area. Small board replacement starts $200–$400; full subfloor leveling on a 1,000 sq ft room runs $1,500–$2,500.'];
    // Hardwood + everything else
    return ['low' => '$7', 'high' => '$14', 'note' => 'Mid-grade solid oak starts around $8/sq ft installed. Premium wide-plank European oak and walnut run $11–$14/sq ft.'];
})();

$__brands = (function () use ($__slugLower, $__titleLower) {
    if (strpos($__slugLower, 'laminate') !== false)
        return ['Pergo', 'Mohawk RevWood', 'Shaw Repel', 'Mannington Restoration', 'Quick-Step'];
    if (strpos($__slugLower, 'vinyl') !== false || strpos($__titleLower, 'lvp') !== false)
        return ['COREtec', 'Shaw Floorté', 'Mannington Adura', 'Mohawk SolidTech', 'Karndean Korlok', 'Armstrong Pryzm'];
    if (strpos($__slugLower, 'tile') !== false || strpos($__slugLower, 'stone') !== false || strpos($__slugLower, 'shower') !== false || strpos($__slugLower, 'bathroom') !== false)
        return ['Daltile', 'Marazzi', 'Florida Tile', 'Emser Tile', 'MSI Surfaces', 'American Olean'];
    if (strpos($__slugLower, 'marble') !== false)
        return ['Daltile Marble', 'MSI Carrara', 'Levantina', 'AKDO', 'Walker Zanger'];
    if (strpos($__slugLower, 'epoxy') !== false || strpos($__slugLower, 'concrete') !== false)
        return ['ArmorPoxy', 'Polyaspartic Pro', 'Behr Premium', 'Rust-Oleum RockSolid', 'Sherwin-Williams ArmorSeal'];
    if (strpos($__slugLower, 'engineered') !== false)
        return ['Shaw Floors', 'Mohawk RevWood', 'Mirage', 'Bruce', 'Mannington', 'Anderson Tuftex'];
    // Hardwood + refinishing + everything else
    return ['Shaw Floors', 'Mohawk', 'Bruce Hardwood', 'Mannington', 'Mirage', 'Armstrong'];
})();

// Admin overrides win — if even one price field is filled, replace the
// smart defaults with what the admin entered.
if ($__adminLow !== '' || $__adminHigh !== '' || $__adminNote !== '') {
    $__priceData = [
        'low'  => $__adminLow  !== '' ? $__adminLow  : $__priceData['low'],
        'high' => $__adminHigh !== '' ? $__adminHigh : $__priceData['high'],
        'note' => $__adminNote !== '' ? $__adminNote : $__priceData['note'],
    ];
}
$__priceData['unit'] = $__adminUnit ?: 'per sq ft';

// Admin-supplied brands take over if filled (comma-separated list).
if ($__adminBrnd !== '') {
    $__brands = array_values(array_filter(array_map('trim', explode(',', $__adminBrnd))));
}

// DFW climate context — universal but rotated by service type so it stays
// relevant to what the buyer is actually shopping for.
$__dfwNotes = (function () use ($__slugLower, $__titleLower) {
    $solid   = (strpos($__slugLower, 'hardwood') !== false || strpos($__slugLower, 'engineered') !== false || strpos($__slugLower, 'refinish') !== false || strpos($__slugLower, 'hand-scraped') !== false);
    $waterproof = (strpos($__slugLower, 'vinyl') !== false || strpos($__slugLower, 'tile') !== false || strpos($__slugLower, 'stone') !== false || strpos($__slugLower, 'epoxy') !== false || strpos($__slugLower, 'shower') !== false || strpos($__slugLower, 'bathroom') !== false || strpos($__titleLower, 'lvp') !== false);
    $items = [];
    $items[] = [
        'icon' => 'fa-temperature-high',
        'title' => 'Texas heat & humidity swings',
        'text'  => 'DFW summers hit 100°F+ with 60–80% humidity, then drop to 30% indoors during dry winters. ' . ($solid
            ? 'Solid wood expands and contracts noticeably — we always acclimate material 48–72 hours on-site and recommend whole-home humidifiers for installs over 1,000 sq ft.'
            : ($waterproof
                ? 'This category handles humidity swings well, which is why it dominates DFW family-room and basement installs.'
                : 'We choose products and adhesives rated for the full DFW temperature range so the install holds up year after year.')),
    ];
    $items[] = [
        'icon' => 'fa-mountain',
        'title' => 'Expansive clay soil + foundation movement',
        'text'  => 'North Texas sits on expansive clay that swells in rainy seasons and shrinks in droughts. Foundations shift slightly — ' . ($solid
            ? 'we check subfloor levelness with a laser before any hardwood install and apply leveling compound where needed (often 1/8"–1/4" of correction in older homes).'
            : 'we use crack-isolation membranes and flexible underlayments where slabs show stress, so your floor doesn\'t telegraph foundation movement.'),
    ];
    if (strpos($__slugLower, 'shower') !== false || strpos($__slugLower, 'bathroom') !== false || strpos($__slugLower, 'tile') !== false) {
        $items[] = [
            'icon' => 'fa-droplet',
            'title' => 'Hard water in DFW',
            'text'  => 'Dallas–Fort Worth tap water is hard (130–180 ppm). For showers and floors near sinks we recommend epoxy grout and quality sealers — they resist mineral buildup that quickly stains cement-based grout.',
        ];
    }
    return $items;
})();

// ---- Service-specific Q&A ----------------------------------------------
// Universal questions every flooring buyer asks. Title is interpolated so
// each service page has unique answers (good for AI extraction + Google's
// FAQ rich results).
$__svcQA = [
    [
        'q' => 'How long does ' . $title . ' installation take?',
        'a' => 'Most ' . $title . ' projects in the DFW area finish in 2–4 days, depending on room size, prep needed, and material. We confirm an exact timeline during the free in-home estimate before any work starts.',
    ],
    [
        'q' => 'How much does ' . $title . ' cost in the DFW area?',
        'a' => 'Pricing depends on material grade, square footage, and subfloor condition. Most homeowners budget $5–$14 per square foot installed for ' . $title . '. We provide a written, fixed-price quote after a free in-home measurement — no surprises, no hidden fees.',
    ],
    [
        'q' => 'Do you offer a free estimate?',
        'a' => 'Yes. Every ' . $title . ' job starts with a free in-home consultation anywhere in the Dallas–Fort Worth metroplex. We measure, check your subfloor, review samples in your actual lighting, and give you a fixed-price quote on the spot.',
    ],
    [
        'q' => 'What warranty do you offer on ' . $title . '?',
        'a' => 'Materials carry the full manufacturer warranty (typically 15–50 years depending on product). Our installation workmanship is warrantied for one year — if anything shifts, gaps, or fails due to our install, we come back and fix it at no charge.',
    ],
    [
        'q' => 'Are you licensed and insured?',
        'a' => 'Yes. Southlake Floors TX is a licensed, insured, family-owned flooring contractor with 20+ years installing in the DFW area. Our installers are full-time employees, not subcontractors.',
    ],
];

$seo = [
    'title'       => ($service['meta_title']       ?? '') ?: ($title . ' | Southlake Floors TX'),
    'description' => $__svcDesc,
    'keywords'    => ($service['meta_keywords']    ?? '') ?: 'flooring, services, ' . $title,
    'og_image'    => ($service['og_image']         ?? '') ?: $heroImg,
    'og_type'     => 'article',
    'canonical'   => $__svcUrl,
    'breadcrumbs' => [
        ['name' => 'Home',     'url' => ''],
        ['name' => 'Services', 'url' => 'flooringservices'],
        ['name' => $title,     'url' => 'services/' . rawurlencode($service['slug'] ?? '')],
    ],
    // Multiple JSON-LD blocks: Service + FAQPage + HowTo (process) + WebPage.
    'jsonld' => array_values(array_filter([
        // 1) Service entity
        [
            '@context'    => 'https://schema.org',
            '@type'       => 'Service',
            '@id'         => $__svcUrl . '#service',
            'name'        => $title,
            'description' => $__svcDesc,
            'image'       => $__heroAbs,
            'url'         => $__svcUrl,
            'serviceType' => $title,
            'category'    => 'Flooring installation',
            'provider'    => ['@id' => rtrim($base_url ?? '/', '/') . '/#business'],
            'areaServed'  => [
                ['@type' => 'State',              'name' => 'Texas'],
                ['@type' => 'AdministrativeArea', 'name' => 'Dallas–Fort Worth Metroplex'],
                ['@type' => 'AdministrativeArea', 'name' => 'Greater Houston'],
                ['@type' => 'AdministrativeArea', 'name' => 'Greater Austin'],
                ['@type' => 'AdministrativeArea', 'name' => 'Greater San Antonio'],
            ],
            'audience'    => ['@type' => 'Audience', 'audienceType' => 'Homeowners and businesses in DFW, Texas'],
            'offers'      => [
                '@type'         => 'Offer',
                'priceCurrency' => 'USD',
                'availability'  => 'https://schema.org/InStock',
                'url'           => rtrim($base_url ?? '/', '/') . '/contact',
                'description'   => 'Free in-home estimate.',
            ],
            'speakable'   => [
                '@type'       => 'SpeakableSpecification',
                'cssSelector' => ['.page-title h2', '.sec-title_heading', '.sec-title_text'],
            ],
        ],

        // 2) WebPage
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'WebPage',
            '@id'        => $__svcUrl . '#webpage',
            'url'        => $__svcUrl,
            'name'       => $title . ' | Southlake Floors TX',
            'description'=> $__svcDesc,
            'isPartOf'   => ['@id' => rtrim($base_url ?? '/', '/') . '/#website'],
            'about'      => ['@id' => $__svcUrl . '#service'],
            'inLanguage' => 'en-US',
        ],

        // 3) FAQPage — common questions about this service.
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            '@id'        => $__svcUrl . '#faq',
            'mainEntity' => array_map(function ($qa) {
                return [
                    '@type' => 'Question',
                    'name'  => $qa['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $qa['a'],
                    ],
                ];
            }, $__svcQA),
        ],

        // 4) HowTo — installation process steps (only if accordion has items).
        $accordion ? [
            '@context'   => 'https://schema.org',
            '@type'      => 'HowTo',
            '@id'        => $__svcUrl . '#howto',
            'name'       => 'How we install ' . $title,
            'description'=> 'Step-by-step process Southlake Floors TX follows on every ' . $title . ' job.',
            'totalTime'  => 'P1D',
            'estimatedCost' => ['@type' => 'MonetaryAmount', 'currency' => 'USD', 'value' => 'Varies'],
            'tool'       => ['Tape measure', 'Moisture meter', 'Subfloor leveling compound', 'Pneumatic flooring nailer / trowel'],
            'supply'     => [$title . ' material', 'Underlayment', 'Adhesive or fasteners'],
            'step'       => array_map(function ($i, $acc) {
                return [
                    '@type' => 'HowToStep',
                    'position' => $i + 1,
                    'name'  => $acc['title'] ?? ('Step ' . ($i + 1)),
                    'text'  => $acc['content'] ?? '',
                ];
            }, array_keys($accordion), $accordion),
        ] : null,
    ])),
];
?>

	<!-- Page Title -->
    <section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
        <div class="auto-container">
			<h1><?= e($title) ?> in Dallas–Fort Worth TX</h1>
			<ul class="bread-crumb clearfix">
				<li><a href="index">Home</a></li>
				<li><a href="flooringservices">Flooring Services</a></li>
				<li><?= e(mb_strimwidth($title, 0, 40, '…')) ?></li>
			</ul>
        </div>
    </section>
    <!-- End Page Title -->

	<!-- Sidebar Page Container -->
    <div class="sidebar-page-container left-sidebar">
    	<div class="auto-container">
        	<div class="row clearfix">

				<!-- Sidebar Side -->
                <div class="sidebar-side col-lg-4 col-md-12 col-sm-12">
                	<aside class="sidebar">

						<!-- Service Widget — scrollable, active highlighted -->
						<div class="sidebar-widget service-widget">
							<div class="widget-content">
								<div class="service-list-header">
									<span>All Services</span>
									<span class="service-list-count"><?= count($all) ?></span>
								</div>
								<ul class="service-list service-list--scroll">
									<?php if (!$all): ?>
										<li><a href="flooringservices">All Services</a></li>
									<?php else: foreach ($all as $it):
										$isActive = !empty($service['slug']) && $it['slug'] === $service['slug']; ?>
										<li<?= $isActive ? ' class="is-active"' : '' ?>>
											<a href="services/<?= e(rawurlencode($it['slug'])) ?>"><?= e($it['title']) ?></a>
										</li>
									<?php endforeach; endif; ?>
								</ul>
								<a class="service-list-all" href="flooringservices">View full services page →</a>
							</div>
						</div>

						<!-- Contact Widget -->
						<?php $__phoneS = setting('contact_phone', ''); ?>
						<?php if ($__phoneS): ?>
						<div class="sidebar-widget contact-widget">
							<div class="widget-content" >
								<div class="image" ></div>
								<div class="title">Contact</div>
								<a class="phone" href="tel:<?= e(tel_href($__phoneS)) ?>"><?= e($__phoneS) ?></a>
							</div>
						</div>
						<?php endif; ?>

					</aside>
				</div>

				<!-- Content Side -->
                <div class="content-side col-lg-8 col-md-12 col-sm-12">
					<div class="service-detail">
						<div class="service-detail_image">
							<img src="<?= e(asset_url($heroImg)) ?>" alt="<?= e($title) ?>" width="770" height="480" fetchpriority="high" />
						</div>
						<h2 class="service-detail_title"><?= e($title) ?></h2>
						<?php if ($desc !== ''): ?>
							<div class="service-detail_body"><?= $desc /* rich text from admin */ ?></div>
						<?php endif; ?>
						<?php if ($points): ?>
						<div class="row clearfix">
							<div class="column col-lg-8 col-md-8 col-sm-12">
								<ul class="service-detail_list">
									<?php foreach ($points as $pt): ?>
										<li><i class="flaticon-checked"></i><?= e($pt) ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
						<?php endif; ?>
						<?php if ($accordion): ?>
						<h3 class="service-detail_subtitle">Our <?= e($title) ?> Process</h3>

						<!-- Accordion Box -->
						<ul class="accordion-box">
							<?php foreach ($accordion as $i => $acc):
								$isFirst  = $i === 0;
								$btnCls   = $isFirst ? 'acc-btn active' : 'acc-btn';
								$contCls  = $isFirst ? 'acc-content current' : 'acc-content';
								$liCls    = $isFirst ? 'accordion block active-block' : 'accordion block';
								$num      = $acc['number']  ?? (string)($i + 1);
								$accTitle = $acc['title']   ?? '';
								$body     = $acc['content'] ?? '';
							?>
							<!-- Block -->
							<li class="<?= e($liCls) ?>">
								<div class="number"><?= e($num) ?></div>
								<div class="<?= e($btnCls) ?>"><div class="icon-outer"><span class="icon flaticon-arrow-down"></span></div><?= e($accTitle) ?></div>
								<div class="<?= e($contCls) ?>">
									<div class="content">
										<p><?= nl2br(e($body)) ?></p>
									</div>
								</div>
							</li>
							<?php endforeach; ?>
						</ul>
						<?php endif; ?>

						<!-- Pricing transparency (smart per-service rates) -->
						<section class="svc-content-block svc-pricing" aria-labelledby="svc-pricing-title">
							<h3 id="svc-pricing-title" class="service-detail_subtitle">What <?= e($title) ?> costs in DFW</h3>
							<p class="svc-content-block__lead">
								Honest, upfront pricing is non-negotiable. Here's the typical installed cost range you should plan for in the Dallas–Fort Worth market:
							</p>
							<div class="svc-price-card">
								<div class="svc-price-card__range">
									<span class="svc-price-card__lbl">Typical installed range</span>
									<span class="svc-price-card__val"><?= e($__priceData['low']) ?>–<?= e($__priceData['high']) ?> <small><?= e($__priceData['unit']) ?></small></span>
								</div>
								<p class="svc-price-card__note"><?= e($__priceData['note']) ?></p>
								<ul class="svc-price-card__bullets">
									<li><i class="fa-solid fa-check"></i> Material + labor + standard prep included</li>
									<li><i class="fa-solid fa-check"></i> Free in-home measurement &amp; written quote</li>
									<li><i class="fa-solid fa-check"></i> Fixed price — quote matches the invoice, no surprises</li>
								</ul>
								<a class="svc-price-card__cta" href="<?= e($base_url) ?>contact">
									Get my exact <?= e($title) ?> quote <i class="fa-solid fa-arrow-right"></i>
								</a>
							</div>
						</section>

						<!-- DFW climate / subfloor context — local SEO depth -->
						<section class="svc-content-block svc-dfw" aria-labelledby="svc-dfw-title">
							<h3 id="svc-dfw-title" class="service-detail_subtitle">What every DFW homeowner should know</h3>
							<p class="svc-content-block__lead">
								Texas weather and soil conditions shape every flooring decision. Here's what we adjust for on every <?= e($title) ?> install in this market:
							</p>
							<div class="svc-dfw__grid">
								<?php foreach ($__dfwNotes as $n): ?>
								<div class="svc-dfw__item">
									<div class="svc-dfw__icon"><i class="fa-solid <?= e($n['icon']) ?>"></i></div>
									<div>
										<strong><?= e($n['title']) ?></strong>
										<p><?= e($n['text']) ?></p>
									</div>
								</div>
								<?php endforeach; ?>
							</div>
						</section>

						<!-- Materials & brands we trust -->
						<section class="svc-content-block svc-brands" aria-labelledby="svc-brands-title">
							<h3 id="svc-brands-title" class="service-detail_subtitle">Materials &amp; brands we install</h3>
							<p class="svc-content-block__lead">
								We've installed every major <?= e($title) ?> brand on the market. The names below are what we recommend most often for DFW homes — for value, durability, and warranty support:
							</p>
							<div class="svc-brands__grid">
								<?php foreach ($__brands as $b): ?>
								<div class="svc-brands__chip"><?= e($b) ?></div>
								<?php endforeach; ?>
							</div>
							<p class="svc-content-block__note"><i class="fa-solid fa-circle-info"></i> Have a brand in mind that's not on this list? We install almost any <?= e($title) ?> product you specify — bring us the SKU at the estimate.</p>
						</section>

						<!-- Service-specific Q&A (visible + matches FAQPage schema in JSON-LD) -->
						<section class="svc-faq" aria-labelledby="svc-faq-title">
							<h3 id="svc-faq-title" class="service-detail_subtitle">Common questions about <?= e($title) ?></h3>
							<div class="svc-faq__list">
								<?php foreach ($__svcQA as $i => $qa): ?>
								<details class="svc-faq__item"<?= $i === 0 ? ' open' : '' ?>>
									<summary class="svc-faq__q">
										<span><?= e($qa['q']) ?></span>
										<i class="fa-solid fa-plus" aria-hidden="true"></i>
									</summary>
									<div class="svc-faq__a"><?= e($qa['a']) ?></div>
								</details>
								<?php endforeach; ?>
							</div>
						</section>

						<!-- Available in DFW Cities — internal-linking + local SEO -->
						<section class="svc-content-block svc-cities" aria-labelledby="svc-cities-title">
							<h3 id="svc-cities-title" class="service-detail_subtitle"><?= e($title) ?> Across the DFW Metroplex</h3>
							<p class="svc-content-block__lead">We install <?= e(strtolower($title)) ?> across every major Dallas–Fort Worth city. Each location page covers neighborhoods, typical home styles, climate considerations, and recent local projects.</p>
							<div class="svc-cities__grid">
								<?php
								$__cityLinks = [
									['slug' => 'southlake',   'name' => 'Southlake, TX'],
									['slug' => 'keller',      'name' => 'Keller, TX'],
									['slug' => 'grapevine',   'name' => 'Grapevine, TX'],
									['slug' => 'colleyville', 'name' => 'Colleyville, TX'],
									['slug' => 'plano',       'name' => 'Plano, TX'],
									['slug' => 'frisco',      'name' => 'Frisco, TX'],
									['slug' => 'dallas',      'name' => 'Dallas, TX'],
									['slug' => 'fort-worth',  'name' => 'Fort Worth, TX'],
								];
								foreach ($__cityLinks as $__c):
								?>
								<a href="flooring-<?= e($__c['slug']) ?>" class="svc-cities__chip">
									<i class="fa-solid fa-location-dot" aria-hidden="true"></i>
									<span><?= e($title) ?> in <?= e($__c['name']) ?></span>
								</a>
								<?php endforeach; ?>
							</div>
							<p class="svc-content-block__note">
								<i class="fa-solid fa-circle-info" aria-hidden="true"></i>
								Don't see your city? We service the entire DFW metroplex — <a href="contact">contact us</a> for a free in-home estimate.
							</p>
						</section>

					</div>
				</div>

			</div>
		</div>
	</div>

	<style>
	/* Service-page content blocks (pricing / DFW notes / brands / FAQ) */
	.svc-content-block { margin-top: 40px; }
	.svc-content-block__lead { margin: 14px 0 18px; font-size: 15.5px; line-height: 1.7; color: #404040; }
	.svc-content-block__note { margin-top: 14px; font-size: 13px; color: #6a6a6a; display: flex; align-items: center; gap: 8px; }
	.svc-content-block__note i { color: #b28333; }

	/* Pricing card */
	.svc-price-card { background: linear-gradient(135deg, #faf6ed 0%, #fff 60%); border: 1px solid #ece5d6; border-radius: 14px; padding: 28px 30px; }
	.svc-price-card__range { display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap; padding-bottom: 16px; border-bottom: 1px solid #ece5d6; }
	.svc-price-card__lbl { font-size: 12px; color: #6a6a6a; text-transform: uppercase; letter-spacing: 0.12em; font-weight: 600; }
	.svc-price-card__val { font-size: 32px; font-weight: 800; color: #0d0d0d; letter-spacing: -0.02em; }
	.svc-price-card__val small { font-size: 14px; font-weight: 500; color: #6a6a6a; letter-spacing: 0; }
	.svc-price-card__note { margin: 14px 0 18px; font-size: 14.5px; line-height: 1.65; color: #404040; }
	.svc-price-card__bullets { list-style: none; padding: 0; margin: 0 0 22px; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 8px 16px; }
	.svc-price-card__bullets li { display: flex; align-items: center; gap: 8px; font-size: 13.5px; color: #2a2a2a; }
	.svc-price-card__bullets i { color: #b28333; font-size: 12px; }
	.svc-price-card__cta { display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; background: #b28333; color: #fff !important; border-radius: 999px; font-size: 14px; font-weight: 600; text-decoration: none; transition: background 0.15s, gap 0.2s; }
	.svc-price-card__cta:hover { background: #95702c; gap: 12px; }

	/* DFW grid */
	.svc-dfw__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-top: 4px; }
	.svc-dfw__item { display: flex; gap: 14px; padding: 18px; background: #fff; border: 1px solid #ece5d6; border-radius: 12px; }
	.svc-dfw__icon { width: 44px; height: 44px; border-radius: 10px; background: #faf6ed; color: #b28333; display: flex; align-items: center; justify-content: center; font-size: 18px; flex: none; }
	.svc-dfw__item strong { display: block; color: #0d0d0d; font-size: 15px; font-weight: 700; margin-bottom: 4px; }
	.svc-dfw__item p { margin: 0; font-size: 14px; line-height: 1.6; color: #5a5a5a; }

	/* Brands */
	.svc-brands__grid { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px; }
	.svc-brands__chip { padding: 9px 18px; border-radius: 999px; background: #fff; border: 1.5px solid #ece5d6; color: #2a2a2a; font-size: 14px; font-weight: 600; transition: border-color 0.15s, color 0.15s; }
	.svc-brands__chip:hover { border-color: #b28333; color: #95702c; }

	/* Cities (internal linking) */
	.svc-cities__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 10px; margin-top: 4px; }
	.svc-cities__chip { display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: #fff; border: 1px solid #ece5d6; border-radius: 10px; color: #2a2a2a !important; text-decoration: none; font-size: 14.5px; font-weight: 500; transition: border-color 0.15s, color 0.15s, transform 0.15s, box-shadow 0.15s; }
	.svc-cities__chip:hover { border-color: #b28333; color: #95702c !important; transform: translateY(-2px); box-shadow: 0 6px 14px rgba(178,131,51,0.12); }
	.svc-cities__chip i { color: #b28333; font-size: 13px; flex: none; }

	/* FAQ */
	.svc-faq { margin-top: 40px; }
	.svc-faq__list { display: flex; flex-direction: column; gap: 10px; margin-top: 18px; }
	.svc-faq__item { background: #fff; border: 1px solid #ece5d6; border-radius: 12px; transition: border-color 0.2s, box-shadow 0.2s; }
	.svc-faq__item[open] { border-color: #d6c8a0; box-shadow: 0 8px 20px rgba(13,13,13,0.05); }
	.svc-faq__q { list-style: none; cursor: pointer; padding: 16px 20px; font-size: 15.5px; font-weight: 600; color: #0d0d0d; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
	.svc-faq__q::-webkit-details-marker { display: none; }
	.svc-faq__q i { color: #b28333; font-size: 14px; flex: none; transition: transform 0.2s; }
	.svc-faq__item[open] .svc-faq__q i { transform: rotate(45deg); }
	.svc-faq__a { padding: 0 20px 18px; font-size: 14.5px; line-height: 1.7; color: #5a5a5a; }

	@media (max-width: 600px) {
		.svc-content-block { margin-top: 30px; }
		.svc-price-card { padding: 22px; }
		.svc-price-card__val { font-size: 28px; }
		.svc-dfw__item { padding: 16px; }
		.svc-faq__q { padding: 14px 16px; font-size: 14.5px; }
		.svc-faq__a { padding: 0 16px 14px; font-size: 14px; }
	}
	</style>

	<!-- Home Contact -->
	<?php
	$__phoneS2 = setting('contact_phone', '');
	$__addrS   = setting('contact_address', '');
	$__emailS  = setting('contact_email', 'southlakefloorstx@gmail.com');
	?>
	<section class="hc">
		<div class="auto-container">
			<div class="hc__wrap">

				<!-- Info Panel -->
				<div class="hc__info">
					<div class="hc__eyebrow"><i class="flaticon-wood-1"></i> Get in Touch</div>
					<h2 class="hc__title">Request Your Free Flooring Estimate</h2>
					<p class="hc__lead">Serving Southlake, Keller, Grapevine, Colleyville, and the greater DFW area. Tell us about your project and we'll follow up within one business day.</p>

					<ul class="hc__items">
						<?php if ($__phoneS2): ?>
						<li class="hc__item">
							<div class="hc__item-ico"><span class="flaticon-telephone"></span></div>
							<div>
								<div class="hc__item-label">Call Anytime</div>
								<div class="hc__item-value"><a href="tel:<?= e(tel_href($__phoneS2)) ?>"><?= e($__phoneS2) ?></a></div>
							</div>
						</li>
						<?php endif; ?>
						<li class="hc__item">
							<div class="hc__item-ico"><span class="flaticon-comment"></span></div>
							<div>
								<div class="hc__item-label">Email Us</div>
								<div class="hc__item-value"><a href="mailto:<?= e($__emailS) ?>"><?= e($__emailS) ?></a></div>
							</div>
						</li>
						<?php if ($__addrS): ?>
						<li class="hc__item">
							<div class="hc__item-ico"><span class="flaticon-pin"></span></div>
							<div>
								<div class="hc__item-label">Service Area</div>
								<div class="hc__item-value"><?= e($__addrS) ?></div>
							</div>
						</li>
						<?php endif; ?>
					</ul>
				</div>

				<!-- Form Panel -->
				<div class="hc__form">
					<h3 class="hc__form-heading">Tell Us About Your Project</h3>
					<p class="hc__form-sub">Share a few details and our team will reach out with recommendations and pricing — no obligation.</p>

					<?php if (!empty($_GET['sent'])): ?>
						<div class="hc__alert hc__alert--ok">Thank you — your request has been received. We'll be in touch shortly.</div>
					<?php elseif (!empty($_GET['error'])): ?>
						<div class="hc__alert hc__alert--err"><?= e($_GET['error']) ?></div>
					<?php endif; ?>

					<form method="post" action="sendemail" novalidate>
						<?= csrf_field() ?>
						<input type="hidden" name="source" value="service-detail">
						<input type="hidden" name="service_slug" value="<?= e($service['slug'] ?? '') ?>">
						<input type="hidden" name="form_ts" value="<?= time() ?>">
						<input class="hc__hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-label="Leave this field blank">

						<div class="hc__grid">
							<div class="hc__field">
								<label for="hc-name">Full Name</label>
								<input id="hc-name" type="text" name="username" placeholder="Your name" required>
							</div>
							<div class="hc__field">
								<label for="hc-email">Email</label>
								<input id="hc-email" type="email" name="email" placeholder="you@example.com" required>
							</div>
							<div class="hc__field">
								<label for="hc-phone">Phone</label>
								<input id="hc-phone" type="tel" name="phone" placeholder="(555) 123-4567">
							</div>
							<div class="hc__field">
								<label for="hc-service">Flooring Type</label>
								<select id="hc-service" name="service">
									<option value="">Not sure yet</option>
									<option>Hardwood</option>
									<option>Luxury Vinyl Plank</option>
									<option>Tile</option>
									<option>Laminate</option>
	
								</select>
							</div>
							<div class="hc__field hc__field--full">
								<label for="hc-msg">Project Details</label>
								<textarea id="hc-msg" name="message" placeholder="Rooms, approximate square footage, timeline, questions…"></textarea>
							</div>
						</div>

						<div class="hc__actions">
							<button type="submit" class="hc__submit">Request Estimate</button>
							<span class="hc__note">We'll respond within one business day.</span>
						</div>
					</form>
				</div>

			</div>
		</div>
	</section>
	<!-- End Home Contact -->
