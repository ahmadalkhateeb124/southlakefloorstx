<?php
$__site = rtrim($base_url ?? '/', '/');

$seo = [
    'title'       => 'DFW Service Areas | Cities We Serve | Southlake Floors TX',
    'description' => 'Southlake Floors TX installs hardwood, vinyl, tile, and laminate flooring across the Dallas–Fort Worth metroplex — Southlake, Keller, Frisco, Plano, Fort Worth, Dallas, and 60+ cities.',
    'keywords'    => 'flooring service area DFW, Southlake Floors locations, flooring installer Dallas Fort Worth area, DFW flooring contractor cities',
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => ''],
        ['name' => 'Service Areas', 'url' => 'service-areas'],
    ],
    'jsonld' => [
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'WebPage',
            '@id'        => $__site . '/service-areas#webpage',
            'url'        => $__site . '/service-areas',
            'name'       => 'DFW Service Areas',
            'description'=> 'Cities served by Southlake Floors TX across Dallas–Fort Worth, Texas.',
            'isPartOf'   => ['@id' => $__site . '/#website'],
            'about'      => ['@id' => $__site . '/#business'],
            'inLanguage' => 'en-US',
        ],
    ],
];

// Cities organized by region. The 4 with dedicated pages link to those;
// the rest list the city name (still picked up as `areaServed` in schema).
$__regions = [
    'DFW Core (Dedicated City Pages)' => [
        ['name' => 'Southlake',    'slug' => 'southlake',    'note' => 'Luxury custom homes · 180+ projects'],
        ['name' => 'Keller',       'slug' => 'keller',       'note' => 'Family homes · 220+ projects'],
        ['name' => 'Grapevine',    'slug' => 'grapevine',    'note' => 'Mixed historic + modern · 160+ projects'],
        ['name' => 'Colleyville',  'slug' => 'colleyville',  'note' => 'Custom estates · 90+ projects'],
    ],
    'Northeast Tarrant County' => [
        'Westlake', 'Trophy Club', 'Roanoke', 'Flower Mound',
        'North Richland Hills', 'Hurst', 'Euless', 'Bedford',
        'Haltom City', 'Watauga', 'Saginaw', 'Lake Worth',
    ],
    'Fort Worth & South' => [
        'Fort Worth', 'Benbrook', 'Burleson', 'Crowley',
        'Mansfield', 'Arlington', 'Grand Prairie', 'Cleburne',
        'Granbury', 'Weatherford', 'Aledo', 'Azle',
    ],
    'Dallas & North Suburbs' => [
        'Dallas', 'Irving', 'Plano', 'Frisco',
        'McKinney', 'Allen', 'Richardson', 'Garland',
        'Mesquite', 'Carrollton', 'Lewisville', 'Denton',
        'Coppell', 'Farmers Branch', 'Addison', 'The Colony',
        'Little Elm', 'Prosper', 'Celina', 'Anna',
    ],
    'East DFW' => [
        'Wylie', 'Sachse', 'Rowlett', 'Rockwall',
        'Heath', 'Forney', 'Terrell',
    ],
    'South DFW' => [
        'DeSoto', 'Cedar Hill', 'Duncanville', 'Lancaster',
        'Balch Springs', 'Seagoville', 'Ennis', 'Waxahachie',
        'Red Oak', 'Midlothian',
    ],
];
?>

<style>
.sa-page { background: #ffffff; padding: 60px 0 80px; }
.sa-wrap { max-width: 1170px; margin: 0 auto; padding: 0 24px; }

.sa-region { margin-bottom: 44px; }
.sa-region__head {
    display: flex;
    align-items: baseline;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 18px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ece5d6;
}
.sa-region h2 {
    margin: 0;
    color: #0d0d0d;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.005em;
}
.sa-region__count {
    font-size: 12.5px;
    color: #95702c;
    background: #faf6ed;
    padding: 3px 10px;
    border-radius: 999px;
    font-weight: 600;
}

.sa-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 12px;
}
.sa-grid--featured { grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px; }

.sa-tile {
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 10px;
    padding: 14px 18px;
    color: #2a2a2a;
    font-size: 14.5px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: border-color 0.15s, color 0.15s, transform 0.15s;
}
.sa-tile i { color: #b28333; font-size: 12px; }

a.sa-tile { text-decoration: none; }
a.sa-tile:hover {
    border-color: #b28333;
    color: #95702c;
    transform: translateY(-2px);
}

.sa-tile--featured {
    flex-direction: column;
    align-items: flex-start;
    padding: 22px;
    background: linear-gradient(135deg, #faf6ed 0%, #fff 60%);
    border-color: #d6c8a0;
}
.sa-tile--featured strong { font-size: 17px; color: #0d0d0d; font-weight: 700; }
.sa-tile--featured small { color: #6a6a6a; font-size: 13px; margin-top: 4px; line-height: 1.45; }
.sa-tile--featured .sa-tile__cta {
    margin-top: 12px;
    color: #95702c;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
a.sa-tile--featured:hover { transform: translateY(-3px); border-color: #b28333; color: #2a2a2a; }
a.sa-tile--featured:hover .sa-tile__cta { color: #b28333; }

.sa-cta {
    margin-top: 50px;
    background: linear-gradient(135deg, #0d0d0d 0%, #1f1f1f 100%);
    color: #fff;
    padding: 44px 40px;
    border-radius: 16px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.sa-cta::before {
    content: '';
    position: absolute;
    top: -80px; left: 50%;
    width: 400px; height: 400px;
    background: radial-gradient(closest-side, rgba(178,131,51,0.25), transparent 70%);
    transform: translateX(-50%);
}
.sa-cta__inner { position: relative; z-index: 1; max-width: 600px; margin: 0 auto; }
.sa-cta h2 { color: #fff; font-size: 24px; margin: 0 0 12px; font-weight: 700; }
.sa-cta p { color: rgba(255,255,255,0.78); margin: 0 0 22px; font-size: 15px; line-height: 1.6; }
.sa-cta__btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 28px;
    background: #b28333;
    color: #fff !important;
    border-radius: 999px;
    font-size: 14.5px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.15s;
}
.sa-cta__btn:hover { background: #95702c; }

@media (max-width: 600px) {
    .sa-region h2 { font-size: 19px; }
    .sa-cta { padding: 32px 24px; }
}
</style>

<!-- Page Title — uses the site's standard hero so it sits below the sticky header -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>Flooring Installation Service Areas — Dallas Fort Worth TX</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li>Service Areas</li>
        </ul>
    </div>
</section>

<section class="sa-page">
    <div class="sa-wrap">

        <div style="text-align:center;max-width:760px;margin:0 auto 50px;">
            <p style="font-size:17px;line-height:1.7;color:#404040;margin:0;">
                Family-owned, locally based in Keller — we install across <strong style="color:#0d0d0d;">60+ cities</strong> from Frisco to Cleburne, Rockwall to Aledo. Same-day estimates anywhere within DFW.
            </p>
        </div>

        <?php foreach ($__regions as $regionName => $cities): ?>
        <div class="sa-region">
            <div class="sa-region__head">
                <h2><?= e($regionName) ?></h2>
                <span class="sa-region__count"><?= count($cities) ?> cities</span>
            </div>

            <?php $isFeatured = strpos($regionName, 'Dedicated') !== false; ?>
            <div class="sa-grid <?= $isFeatured ? 'sa-grid--featured' : '' ?>">
                <?php foreach ($cities as $city): ?>
                    <?php if (is_array($city) && isset($city['slug'])): ?>
                        <a class="sa-tile sa-tile--featured" href="<?= e($base_url) ?>flooring-<?= e($city['slug']) ?>">
                            <strong><?= e($city['name']) ?>, TX</strong>
                            <small><?= e($city['note']) ?></small>
                            <span class="sa-tile__cta">View page <i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    <?php else: ?>
                        <div class="sa-tile">
                            <i class="fa-solid fa-location-dot"></i>
                            <?= e($city) ?>, TX
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="sa-cta">
            <div class="sa-cta__inner">
                <h2>Don't see your city? We probably still serve you.</h2>
                <p>Our standard service radius covers the entire DFW metroplex and surrounding counties (Tarrant, Dallas, Denton, Collin, Rockwall, Ellis, Johnson, Parker). For larger projects we travel anywhere in Texas.</p>
                <a class="sa-cta__btn" href="<?= e($base_url) ?>contact">
                    Check coverage for my address <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

    </div>
</section>
