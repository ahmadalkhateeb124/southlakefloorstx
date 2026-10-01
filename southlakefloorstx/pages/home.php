<?php
$seo = [
    'title' => 'Flooring Installation Near Me in Dallas TX | Hardwood, Vinyl, Tile & Laminate Experts',
    'description' => 'Looking for flooring installation near you in Dallas TX? We install hardwood, vinyl plank (LVP), tile & laminate floors. Affordable prices, fast service & free estimates across DFW including Plano, Frisco & Fort Worth.',
    'keywords' => 'flooring installation near me, flooring installers Dallas TX, hardwood floor installation cost Dallas, vinyl plank flooring installers near me, tile flooring contractors DFW, laminate flooring installation Dallas TX, cheap flooring installation Dallas, best flooring company near me, LVP flooring Frisco TX, flooring services Fort Worth TX, flooring repair Dallas TX, floor replacement near me',
    'og_image' => 'assets/images/main-slider/main1.webp',
    // WebPage + Speakable schema — lets voice / AI assistants
    // (Google Assistant, Bing Copilot, Siri) read the most important parts aloud.
    'jsonld' => [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        '@id' => rtrim($base_url ?? '/', '/') . '/#webpage',
        'url' => rtrim($base_url ?? '/', '/') . '/',
        'name' => 'Flooring Installation Services in Dallas TX | Hardwood, Vinyl, Tile & Laminate',
        'description' => 'Professional flooring installation services in Dallas–Fort Worth. We install hardwood, luxury vinyl plank (LVP), tile, and laminate flooring with affordable pricing and fast turnaround.',
        'inLanguage' => 'en-US',

        'about' => [
            '@type' => 'Service',
            'name' => 'Flooring Installation Services',
            'serviceType' => 'Floor Installation',
        ],

        'areaServed' => [
            '@type' => 'Place',
            'name' => 'Dallas–Fort Worth TX'
        ],

        'speakable' => [
            '@type' => 'SpeakableSpecification',
            'cssSelector' => [
                '.sf-hero__title',
                '.sec-title_heading',
                '.about-one_text',
            ],
        ],
    ],
];
?>

<!-- Hero Section — background video under a black fog + gradient overlay.
Uses the `sf-hero` prefix so the old slider CSS cannot apply to it.
 -->

<section class="sf-hero">
    <?php $__phone = setting('contact_phone', ''); ?>
    <video class="sf-hero__video" autoplay muted loop playsinline preload="auto"
        poster="assets/images/hero-video-poster.jpg" aria-hidden="true">
        <source src="assets/images/hero-video.mp4" type="video/mp4">
    </video>
    <div class="sf-hero__overlay" aria-hidden="true"></div>
    <div class="sf-hero__fog" aria-hidden="true"></div>

    <div class="sf-hero__container">
        <div class="sf-hero__content">

            <h1 class="sf-hero__title">
                Flooring Installation Near Me in Dallas TX |
                <span class="sf-hero__accent">Hardwood, Vinyl, Tile &amp; Laminate</span>
            </h1>

            <p class="sf-hero__desc">
                Get fast, affordable flooring installation in Dallas–Fort Worth. We install hardwood, luxury vinyl plank
                (LVP), tile, and laminate floors with expert craftsmanship and free estimates.
            </p>

            <div class="sf-hero__cta-wrap">
                <a href="services" class="sf-hero__cta">
                    Get Free Estimate <span aria-hidden="true">→</span>
                </a>

                <?php if ($__phone): ?>
                    <a href="tel:<?= e(tel_href($__phone)) ?>" class="sf-hero__phone">
                        <i class="flaticon-call" aria-hidden="true"></i>
                        Call Now: <?= e($__phone) ?>
                    </a>
                <?php endif; ?>
            </div>

            <ul class="sf-hero__trust">
                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Free in-home estimates</li>
                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Fixed, written pricing</li>
                <li><i class="fa-solid fa-check" aria-hidden="true"></i> Family-owned local crew</li>
            </ul>

        </div>
    </div>
</section>
<style>
    /* Standalone video hero — independent of the old slider CSS.
   All selectors use the `sf-hero` prefix so no existing rules can match. */
    .sf-hero {
        position: relative;
        min-height: 680px;
        height: 90vh;
        max-height: 900px;
        display: flex;
        align-items: center;
        padding: 150px 24px 70px;
        overflow: hidden;
        color: #fff;
        background: #0d0d0d url(assets/images/hero-video-poster.jpg) center/cover no-repeat;
        isolation: isolate;
    }

    .sf-hero__video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -3;
    }

    /* Black gradient: heavy on the text side, fading toward the right,
       plus a dark floor at the bottom so the next section starts cleanly. */
    .sf-hero__overlay {
        position: absolute;
        inset: 0;
        z-index: -2;
        pointer-events: none;
        background:
            radial-gradient(ellipse 55% 60% at 12% 90%, rgba(178, 131, 51, 0.16) 0%, rgba(178, 131, 51, 0) 70%),
            linear-gradient(90deg, rgba(0, 0, 0, 0.72) 0%, rgba(0, 0, 0, 0.45) 40%, rgba(0, 0, 0, 0.1) 75%, rgba(0, 0, 0, 0) 100%),
            linear-gradient(0deg, rgba(0, 0, 0, 0.55) 0%, rgba(0, 0, 0, 0) 25%),
            linear-gradient(180deg, rgba(0, 0, 0, 0.45) 0%, rgba(0, 0, 0, 0) 22%);
    }

    /* Black fog — soft dark clouds drifting slowly across the video. */
    .sf-hero__fog,
    .sf-hero__fog::before {
        position: absolute;
        inset: -20% -30%;
        z-index: -1;
        pointer-events: none;
        background:
            radial-gradient(ellipse 35% 30% at 20% 40%, rgba(0, 0, 0, 0.55), transparent 70%),
            radial-gradient(ellipse 30% 25% at 65% 70%, rgba(0, 0, 0, 0.45), transparent 70%),
            radial-gradient(ellipse 40% 30% at 85% 25%, rgba(0, 0, 0, 0.4), transparent 70%);
        filter: blur(30px);
        opacity: 0.45;
        animation: sfFog 28s ease-in-out infinite alternate;
    }

    .sf-hero__fog::before {
        content: "";
        inset: 0;
        opacity: 0.6;
        animation: sfFog2 36s ease-in-out infinite alternate;
    }

    @keyframes sfFog {
        from { transform: translate3d(-6%, 0, 0) scale(1); }
        to   { transform: translate3d(6%, -3%, 0) scale(1.08); }
    }

    @keyframes sfFog2 {
        from { transform: translate3d(8%, 4%, 0) scale(1.1); }
        to   { transform: translate3d(-8%, -2%, 0) scale(1); }
    }

    @media (prefers-reduced-motion: reduce) {
        .sf-hero__fog,
        .sf-hero__fog::before {
            animation: none;
        }
    }

    .sf-hero__container {
        position: relative;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .sf-hero__content {
        max-width: 860px;
    }


    .sf-hero__title {
        color: #fff;
        font-size: 50px;
        line-height: 1.12;
        font-weight: 700;
        margin: 0 0 20px;
        letter-spacing: -0.01em;
        text-shadow: 0 2px 24px rgba(0, 0, 0, 0.35);
    }

    .sf-hero__accent {
        display: block;
        background: linear-gradient(90deg, #f6dfa8 0%, #d4a24c 45%, #b28333 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: none;
    }

    .sf-hero__desc {
        max-width: 620px;
        margin: 0 0 36px;
        font-size: 18px;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.82);
    }

    .sf-hero__cta-wrap {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .sf-hero__cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 17px 34px;
        background: linear-gradient(135deg, #d4a24c 0%, #b28333 100%);
        color: #fff !important;
        border-radius: 999px;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-decoration: none;
        transition: gap 0.2s, transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 10px 30px rgba(178, 131, 51, 0.4);
    }

    .sf-hero__cta:hover {
        gap: 14px;
        transform: translateY(-2px);
        box-shadow: 0 14px 36px rgba(178, 131, 51, 0.55);
        color: #fff !important;
    }

    .sf-hero__phone {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 28px;
        color: #fff !important;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        transition: background 0.2s, border-color 0.2s;
    }

    .sf-hero__phone i {
        color: #d4a24c;
    }

    .sf-hero__phone:hover {
        background: rgba(255, 255, 255, 0.16);
        border-color: rgba(212, 162, 76, 0.7);
        color: #fff !important;
    }

    .sf-hero__trust {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 28px;
        margin: 28px 0 0;
        padding: 0;
        list-style: none;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.78);
    }

    .sf-hero__trust i {
        margin-right: 6px;
        color: #d4a24c;
    }

    @media (max-width: 991px) {
        .sf-hero {
            height: auto;
            max-height: none;
            min-height: 620px;
            padding: 130px 20px 60px;
        }

        .sf-hero__title {
            font-size: 42px;
        }

        .sf-hero__desc {
            font-size: 16px;
        }
    }

    @media (max-width: 600px) {
        .sf-hero {
            min-height: 580px;
            padding: 120px 18px 50px;
        }

        .sf-hero__overlay {
            background:
                linear-gradient(0deg, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.45) 60%, rgba(0, 0, 0, 0.5) 100%);
        }


        .sf-hero__title {
            font-size: 30px;
            line-height: 1.18;
            margin-bottom: 18px;
        }

        .sf-hero__desc {
            font-size: 15px;
            margin-bottom: 26px;
        }

        .sf-hero__cta,
        .sf-hero__phone {
            width: 100%;
            justify-content: center;
            padding: 15px 24px;
            font-size: 14px;
        }

        .sf-hero__trust {
            gap: 8px 18px;
            margin-top: 26px;
            font-size: 13px;
        }
    }
</style>
<!-- End Hero Section -->

<!-- About One -->
<section class="about-one">
    <div class="auto-container">

        <div class="row clearfix">
            <!-- Image Column -->
            <div class="about-one_image-column col-lg-6 col-md-12 col-sm-12">
                <div class="about-one_image-outer">
                    <div class="about-one_image">
                        <img src="assets/images/resource/about.webp" alt="Southlake Floors TX team at work" width="540"
                            height="640" loading="lazy" />
                    </div>
                    <div class="about-one_experiance">
                        <div class="about-one_circle" style="background-image:url(assets/images/icons/experiance.png)">
                        </div>
                        <span>20</span>
                    </div>
                </div>
            </div>
            <div class="about-one_content-column col-lg-6 col-md-12 col-sm-12">
                <div class="about-one_content-outer">
                    <div class="sec-title">
                        <div class="sec-title_title">
                            <i class="flaticon-wood-1"></i> About Our Flooring Services
                        </div>

                        <h2 class="sec-title_heading">
                            Professional Flooring Installation in Dallas TX & DFW Area
                        </h2>

                        <div class="sec-title_text">
                            Looking for reliable flooring installation near you in Dallas TX? We specialize in hardwood flooring,
                            luxury vinyl plank (LVP), tile, and laminate installation for homes and businesses across the Dallas–Fort Worth area.
                            Our experienced installers deliver high-quality results with fast turnaround and competitive pricing.
                        </div>
                    </div>

                    <div class="about-one_text">
                        We provide complete flooring services including floor replacement, repair, and new installation.
                        Serving Dallas, Fort Worth, Plano, Frisco, Keller, Grapevine, and surrounding DFW cities,
                        we are known for professional service, honest pricing, and long-lasting results.
                    </div>

                    <div class="row clearfix">
                        <div class="column col-lg-6 col-md-6 col-sm-12">
                            <ul class="about-one_list">
                                <li>Hardwood, Vinyl Plank (LVP), Tile & Laminate Installation</li>
                                <li>Affordable flooring installation near you</li>
                                <li>Floor repair & replacement services</li>
                            </ul>
                        </div>

                        <div class="column col-lg-6 col-md-6 col-sm-12">
                            <ul class="about-one_list">
                                <li>Experienced flooring installers in Dallas TX</li>
                                <li>Free in-home estimates & fast scheduling</li>
                                <li>Serving all Dallas–Fort Worth areas</li>
                            </ul>
                        </div>
                    </div>

                    <!-- About Button -->
                    <div class="about-one_button">
                        <a href="about" class="theme-btn btn-style-one">
                            <span class="btn-wrap">
                                <span class="text-one">Learn More About Our Services</span>
                                <span class="text-two">Learn More About Our Services</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End About One -->

<!-- Trust strip -->
<section class="trust-strip">
    <div class="auto-container">
        <div class="trust-strip__grid">
            <div class="trust-strip__item">
                <i class="fa-solid fa-id-badge"></i>
                <div>
                    <strong>Licensed</strong>
                    <span>Texas contractor</span>
                </div>
            </div>
            <div class="trust-strip__item">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>Insured</strong>
                    <span>Full coverage on every job</span>
                </div>
            </div>
            <div class="trust-strip__item">
                <i class="fa-solid fa-medal"></i>
                <div>
                    <strong>20+ Years</strong>
                    <span>Hands-on installation</span>
                </div>
            </div>
            <div class="trust-strip__item">
                <i class="fa-solid fa-house-chimney"></i>
                <div>
                    <strong>Family-Owned</strong>
                    <span>Local DFW business</span>
                </div>
            </div>
            <div class="trust-strip__item">
                <i class="fa-solid fa-handshake"></i>
                <div>
                    <strong>Fixed Pricing</strong>
                    <span>No surprises, no upsells</span>
                </div>
            </div>

        </div>
    </div>
</section>
<style>
    .trust-strip {
        padding: 50px 0;
        background: #ffffff;
        border-top: 1px solid #ece5d6;
        border-bottom: 1px solid #ece5d6;
    }

    .trust-strip__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 22px;
    }

    .trust-strip__item {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .trust-strip__item i {
        width: 46px;
        height: 46px;
        background: #fff;
        border: 1px solid #ece5d6;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b28333;
        font-size: 18px;
        flex: none;
    }

    .trust-strip__item strong {
        display: block;
        color: #0d0d0d;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.25;
    }

    .trust-strip__item span {
        display: block;
        color: #6a6a6a;
        font-size: 12.5px;
        line-height: 1.45;
        margin-top: 2px;
    }

    /* Tablet — 3 columns for compact density */
    @media (max-width: 991px) {
        .trust-strip__grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
    }

    /* Mobile — switch to centered card-style 2-column grid */
    @media (max-width: 600px) {
        .trust-strip {
            padding: 32px 0;
        }

        .trust-strip__grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .trust-strip__item {
            flex-direction: column;
            text-align: center;
            gap: 10px;
            padding: 16px 12px;
            background: #faf6ed;
            border: 1px solid #ece5d6;
            border-radius: 12px;
        }

        .trust-strip__item i {
            width: 42px;
            height: 42px;
            background: #fff;
            font-size: 17px;
        }

        .trust-strip__item strong {
            font-size: 13px;
        }

        .trust-strip__item span {
            font-size: 11.5px;
            line-height: 1.4;
        }

        /* Last item (Fixed Pricing) spans full width when count is odd */
        .trust-strip__item:last-child:nth-child(odd) {
            grid-column: 1 / -1;
            flex-direction: row;
            justify-content: center;
            text-align: left;
        }
    }

    @media (max-width: 360px) {
        .trust-strip__grid {
            grid-template-columns: 1fr;
        }

        .trust-strip__item:last-child:nth-child(odd) {
            grid-column: auto;
        }

        .trust-strip__item {
            flex-direction: row;
            text-align: left;
        }
    }
</style>
<!-- End Trust strip -->

<!-- Services Highlight — modern card grid (replaces old services-one) -->
<section class="hsv">
    <div class="auto-container">
        <div class="hsv__head">

            <div class="hsv__pill">
                <i class="fa-solid fa-screwdriver-wrench"></i> Flooring Services in Dallas TX
            </div>

            <h2 class="hsv__title">
                Professional Flooring Installation Services in Dallas–Fort Worth
            </h2>

            <p class="hsv__sub">
                Looking for flooring installation near you in Dallas TX? We offer hardwood flooring,
                luxury vinyl plank (LVP), tile, laminate, and floor refinishing services for homes and businesses across DFW.
                Explore our services below and find the perfect flooring solution for your project.
            </p>
        </div>

        <div class="hsv__grid">
            <?php
            $__highlights = [
                [
                    'icon' => 'fa-tree',
                    'title' => 'Hardwood Flooring Installation Dallas TX',
                    'desc' => 'Solid & engineered hardwood flooring installation including white oak, walnut, and hickory. Durable, premium, and long-lasting.',
                    'href' => 'services/hardwood-flooring-installation',
                ],
                [
                    'icon' => 'fa-water',
                    'title' => 'Luxury Vinyl Plank (LVP) Installation Near You',
                    'desc' => 'Waterproof vinyl plank flooring installation perfect for kitchens, bathrooms, and basements. Affordable and modern flooring solution.',
                    'href' => 'services/luxury-vinyl-plank-installation',
                ],
                [
                    'icon' => 'fa-table-cells-large',
                    'title' => 'Tile & Stone Flooring Installation DFW',
                    'desc' => 'Professional tile installation including porcelain, ceramic, and natural stone for floors, bathrooms, and showers.',
                    'href' => 'services/tile-and-stone-flooring',
                ],
                [
                    'icon' => 'fa-paint-roller',
                    'title' => 'Hardwood Floor Refinishing & Sanding',
                    'desc' => 'Restore your hardwood floors with sanding, staining, and refinishing services for a like-new finish.',
                    'href' => 'services/hardwood-refinishing-and-sanding',
                ],
                [
                    'icon' => 'fa-stairs',
                    'title' => 'Stair Installation & Refinishing',
                    'desc' => 'Custom stair installation, treads, risers, and refinishing services to match your flooring design.',
                    'href' => 'services/stair-installation-refinishing',
                ],
                [
                    'icon' => 'fa-clipboard-check',
                    'title' => 'Free Flooring Estimate Dallas TX',
                    'desc' => 'Schedule a free in-home estimate with accurate measurements, material samples, and a fixed-price quote.',
                    'href' => 'contact',
                    'cta' => true,
                ],
            ];
            foreach ($__highlights as $h): ?>
                <a class="hsv-card<?= !empty($h['cta']) ? ' hsv-card--cta' : '' ?>" href="<?= e($base_url . $h['href']) ?>">
                    <span class="hsv-card__icon"><i class="fa-solid <?= e($h['icon']) ?>"></i></span>

                    <!-- H3 مهم للـ SEO -->
                    <h3 class="hsv-card__title"><?= $h['title'] ?></h3>

                    <p class="hsv-card__desc"><?= $h['desc'] ?></p>

                    <span class="hsv-card__arrow">
                        <?= !empty($h['cta']) ? 'Get Free Quote' : 'Learn More About Service' ?>
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="hsv__footer">
            <a href="<?= e($base_url) ?>flooringservices" class="hsv__all">
                View all flooring installation services in Dallas TX <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>



<style>
    .hsv {
        padding: 90px 0 80px;
        background: #ffffff;
    }

    .hsv__head {
        text-align: center;
        max-width: 760px;
        margin: 0 auto 50px;
    }

    .hsv__pill {
        display: inline-block;
        padding: 6px 14px;
        background: #faf6ed;
        color: #95702c;
        border: 1px solid #ece5d6;
        border-radius: 999px;
        font-size: 11.5px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .hsv__pill i {
        margin-right: 6px;
    }

    .hsv__title {
        margin: 0 0 12px;
        color: #0d0d0d;
        font-size: clamp(26px, 3.4vw, 36px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.015em;
    }

    .hsv__sub {
        margin: 0;
        color: #6a6a6a;
        font-size: 15.5px;
        line-height: 1.65;
    }

    .hsv__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 22px;
    }

    .hsv-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #ece5d6;
        border-radius: 16px;
        padding: 28px 26px 24px;
        color: inherit;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    /* Subtle border-color shift only — no transforms / no glow line */
    .hsv-card:hover {
        border-color: #d6c8a0;
        color: inherit;
    }

    .hsv-card__icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: linear-gradient(135deg, #faf6ed 0%, #efe4cc 100%);
        color: #b28333;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 18px;
    }

    .hsv-card__title {
        margin: 0 0 8px;
        color: #0d0d0d;
        font-size: 19px;
        font-weight: 700;
        letter-spacing: -0.005em;
    }

    .hsv-card__desc {
        margin: 0 0 18px;
        color: #5a5a5a;
        font-size: 14.5px;
        line-height: 1.6;
        flex: 1;
    }

    .hsv-card__arrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #95702c;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Featured CTA card — different look (still no animation) */
    .hsv-card--cta {
        background: linear-gradient(135deg, #0d0d0d 0%, #1f1f1f 100%);
        border-color: transparent;
        color: #fff;
    }

    .hsv-card--cta::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 220px;
        height: 220px;
        background: radial-gradient(closest-side, rgba(178, 131, 51, .3), transparent 70%);
        pointer-events: none;
    }

    .hsv-card--cta:hover {
        color: #fff;
        border-color: transparent;
    }

    .hsv-card--cta .hsv-card__icon {
        background: rgba(178, 131, 51, .2);
        color: #f5d9a8;
    }

    .hsv-card--cta .hsv-card__title {
        color: #fff;
    }

    .hsv-card--cta .hsv-card__desc {
        color: rgba(255, 255, 255, .72);
    }

    .hsv-card--cta .hsv-card__arrow {
        color: #f5d9a8;
    }

    .hsv__footer {
        text-align: center;
        margin-top: 36px;
    }

    .hsv__all {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 13px 26px;
        background: transparent;
        color: #0d0d0d;
        border: 1.5px solid #0d0d0d;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background .15s ease, color .15s ease, gap .2s ease;
    }

    .hsv__all:hover {
        background: #0d0d0d;
        color: #fff !important;
        gap: 14px;
    }

    @media (max-width: 600px) {
        .hsv {
            padding: 60px 0 50px;
        }

        .hsv__head {
            margin-bottom: 36px;
        }

        .hsv__grid {
            gap: 16px;
        }

        .hsv-card {
            padding: 22px 22px 20px;
        }

        .hsv-card__icon {
            width: 48px;
            height: 48px;
            font-size: 19px;
            margin-bottom: 14px;
        }
    }
</style>
<!-- End Services Highlight -->
<!-- Modern Gallery (Natural Heights) -->
<section class="home-gallery">
    <div class="auto-container">
  <div class="sec-title centered">
            <div class="sec-title_title">
                <i class="flaticon-wood-1"></i> Our  Fleet
            </div>

            <h2 class="sec-title_heading">
                Flooring Installation Projects in Dallas–Fort Worth
            </h2>
        </div>

        <div class="home-gallery__grid">

            <!-- Top Big -->
            <div class="home-gallery__item home-gallery__item--big">
                <img src="assets/images/car2.jpeg" alt="Vehicle 1" loading="lazy">
            </div>

            <!-- Bottom Left -->
            <div class="home-gallery__item">
                <img src="assets/images/car1.jpeg" alt="Vehicle 2" loading="lazy">
            </div>
            <!-- Bottom Right -->
            <div class="home-gallery__item">
                <img src="assets/images/car3.jpeg" alt="Vehicle 3" loading="lazy">
            </div>

        </div>

    </div>
</section>

<style>
    .home-gallery {
        padding: 90px 0 170px;
        background: #fff;
    }

    /* Grid */
    .home-gallery__grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 20px;
        align-items: start;
    }

    /* Top image */
    .home-gallery__item--big {
        grid-column: span 2;
    }

    /* Card */
    .home-gallery__item {
        border-radius: 16px;
        overflow: hidden;
        background: #000;
    }

    /* Image */
    .home-gallery__item img {
        width: 100%;
        height: auto;
        display: block;
    }

    /* Hover */
    .home-gallery__item:hover img {
        transform: scale(1.04);
        transition: transform 0.4s ease;
    }

    /* Mobile */
    @media (max-width: 600px) {
        .home-gallery {
            padding: 60px 0 150px;
        }

        .home-gallery__grid {
            grid-template-columns: 1fr;
        }

        .home-gallery__item--big {
            grid-column: span 1;
        }
    }
</style>
<!-- Cta One -->

<section class="cta-one">
    <div class="auto-container">
        <div class="row clearfix">

            <!-- CTA One Image -->
            <div class="cta-one_images-column col-lg-4 col-md-4 col-sm-12">
                <div class="cta-one_images-outer">

                    <div class="cta-one_image">
                        <img src="assets/images/resource/cta-1.jpg" alt="Hardwood flooring installation Dallas TX project" loading="lazy" />
                    </div>

                    <div class="cta-one_image-two">
                        <img src="assets/images/resource/cta-2.jpg" alt="Tile and vinyl flooring installation DFW area" loading="lazy" />
                    </div>

                </div>
            </div>

            <!-- CTA One Content -->
            <div class="cta-one_content-column col-lg-8 col-md-8 col-sm-12">
                <div class="cta-one_content-outer">

                    <h2 class="cta-one_title">
                        Need Flooring Installation in Dallas–Fort Worth TX?
                    </h2>

                    <p class="cta-one_text">
                        Get professional hardwood, luxury vinyl plank (LVP), tile, and laminate flooring installation near you.
                        Fast service, affordable pricing, and free in-home estimates across Dallas, Plano, Frisco, and surrounding areas.
                    </p>

                    <div class="cta-one_button">
                        <a href="contact" class="theme-btn btn-style-three">
                            <span class="btn-wrap">
                                <span class="text-one">Get Free Estimate</span>
                                <span class="text-two">Get Free Estimate</span>
                            </span>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- End Cta One -->


<!-- Services Showcase — full-bleed image grid with hover overlays -->
<!-- Services Showcase — SEO Optimized Full Version -->
<?php
$homeServices = [];
if (!empty($pdo)) {
    try {
        $stmt = $pdo->query("SELECT id, title, slug, short_description, featured_image, featured_thumb FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 8");
        $homeServices = $stmt->fetchAll();
    } catch (Throwable $e) {
        $homeServices = [];
    }
}
?>

<?php if ($homeServices): ?>
    <section class="hsv2">
        <div class="auto-container">

            <!-- HEADER -->
            <div class="hsv2__head">
                <span class="hsv2__pill">
                    <i class="fa-solid fa-house-chimney"></i>
                    Flooring Services Dallas TX
                </span>

                <h2 class="hsv2__title">
                    Professional Flooring Installation Services in Dallas–Fort Worth
                </h2>

                <p class="hsv2__sub">
                    Looking for flooring installation near you in Dallas TX? Explore hardwood, luxury vinyl plank (LVP),
                    tile, laminate, and refinishing services across Dallas–Fort Worth with expert installers and free
                    estimates.
                </p>
            </div>

            <!-- GRID -->
            <div class="hsv2__grid">
                <?php foreach ($homeServices as $i => $s):

                    $imgSrc = $s['featured_image'] ?: $s['featured_thumb']
                        ?: ('assets/images/resource/service-' . (($i % 4) + 1) . '.jpg');

                    $link = $base_url . 'services/' . rawurlencode($s['slug']);
                    $desc = trim((string) ($s['short_description'] ?? ''));

                    $cls = $i === 0 ? 'hsv2-card hsv2-card--lg' : 'hsv2-card';
                    ?>

                    <a class="<?= $cls ?>" href="<?= e($link) ?>" aria-label="<?= e($s['title']) ?> flooring service Dallas TX">

                        <!-- IMAGE -->
                        <span class="hsv2-card__media">
                            <img src="<?= e(asset_url($imgSrc)) ?>"
                                alt="<?= e($s['title']) ?> installation Dallas TX flooring contractor" loading="lazy">
                        </span>

                        <!-- OVERLAY -->
                        <span class="hsv2-card__overlay">

                            <span class="hsv2-card__num">
                                <?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>

                            <span class="hsv2-card__body">

                                <span class="hsv2-card__title">
                                    <?= e($s['title']) ?> in Dallas TX
                                </span>

                                <?php if ($desc !== ''): ?>
                                    <span class="hsv2-card__desc">
                                        <?= e(mb_strimwidth($desc, 0, 110, '…')) ?>
                                    </span>
                                <?php endif; ?>

                                <span class="hsv2-card__cta">
                                    View Service <i class="fa-solid fa-arrow-right"></i>
                                </span>

                            </span>
                        </span>

                    </a>

                <?php endforeach; ?>
            </div>

            <!-- FOOTER -->
            <div class="hsv2__footer">
                <a href="<?= e($base_url) ?>flooringservices" class="hsv2__all">
                    Explore all flooring installation services in Dallas–Fort Worth TX
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- FULL CSS -->
    <style>
        /* =========================
       SECTION BASE
    ========================= */
        .hsv2 {
            padding: 100px 0 90px;
            background: #ffffff;
            position: relative;
        }

        /* =========================
       HEADER
    ========================= */
        .hsv2__head {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 50px;
        }

        .hsv2__pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            background: #fff;
            color: #95702c;
            border: 1px solid #ece5d6;
            border-radius: 999px;
            font-size: 11.5px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .hsv2__title {
            margin: 0 0 12px;
            color: #0d0d0d;
            font-size: clamp(28px, 3.5vw, 42px);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .hsv2__sub {
            margin: 0;
            color: #6a6a6a;
            font-size: 15.5px;
            line-height: 1.7;
        }

        /* =========================
       GRID
    ========================= */
        .hsv2__grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 280px;
            gap: 18px;
        }

        /* =========================
       CARD
    ========================= */
        .hsv2-card {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            display: block;
            background: #111;
            color: #fff !important;
            text-decoration: none;
            transition: transform 0.25s ease;
        }

        .hsv2-card:hover {
            transform: translateY(-4px);
        }

        /* BIG CARD */
        .hsv2-card--lg {
            grid-column: span 2;
            grid-row: span 2;
        }

        /* IMAGE */
        .hsv2-card__media {
            position: absolute;
            inset: 0;
        }

        .hsv2-card__media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
            filter: brightness(0.9);
        }

        .hsv2-card:hover .hsv2-card__media img {
            transform: scale(1.07);
            filter: brightness(0.65);
        }

        /* OVERLAY */
        .hsv2-card__overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 22px;
            background: linear-gradient(180deg,
                    rgba(0, 0, 0, 0) 30%,
                    rgba(0, 0, 0, 0.45) 60%,
                    rgba(0, 0, 0, 0.85) 100%);
        }

        /* NUMBER */
        .hsv2-card__num {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(178, 131, 51, 0.95);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        /* TITLE */
        .hsv2-card__title {
            display: block;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 6px;
            line-height: 1.3;
        }

        .hsv2-card--lg .hsv2-card__title {
            font-size: 26px;
        }

        /* DESCRIPTION */
        .hsv2-card__desc {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* CTA */
        .hsv2-card__cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #f5d9a8;
            font-size: 13.5px;
            font-weight: 700;
            transition: gap 0.2s ease;
        }

        .hsv2-card:hover .hsv2-card__cta {
            gap: 12px;
            color: #fff;
        }

        /* =========================
       FOOTER
    ========================= */
        .hsv2__footer {
            text-align: center;
            margin-top: 40px;
        }

        .hsv2__all {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: #b28333;
            color: #fff !important;
            border-radius: 999px;
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .hsv2__all:hover {
            background: #95702c;
            transform: translateY(-2px);
            gap: 14px;
        }

        /* =========================
       RESPONSIVE
    ========================= */
        @media (max-width: 1100px) {
            .hsv2__grid {
                grid-template-columns: repeat(3, 1fr);
                grid-auto-rows: 260px;
            }

            .hsv2-card--lg {
                grid-column: span 3;
                grid-row: span 1;
            }
        }

        @media (max-width: 760px) {
            .hsv2 {
                padding: 70px 0;
            }

            .hsv2__grid {
                grid-template-columns: repeat(2, 1fr);
                grid-auto-rows: 220px;
                gap: 14px;
            }

            .hsv2-card--lg {
                grid-column: span 2;
            }

            .hsv2-card__title {
                font-size: 16px;
            }

            .hsv2-card__desc {
                display: none;
            }
        }

        @media (max-width: 460px) {
            .hsv2__grid {
                grid-template-columns: 1fr;
                grid-auto-rows: 200px;
            }

            .hsv2-card--lg {
                grid-column: span 1;
            }
        }
    </style>

<?php endif; ?>
<!-- End Services Showcase -->

<!-- SEO content block — rich keyword-targeted copy for organic ranking -->
<section class="seo-copy">
    <div class="auto-container">

        <div class="seo-copy__grid">

            <!-- MAIN CONTENT -->
            <div class="seo-copy__main">

                <h2 class="seo-copy__title">
                    Expert Flooring Installation Company in Dallas–Fort Worth TX
                </h2>

                <p class="seo-copy__lead">
                    If you're searching for <strong>flooring installation near you in Dallas TX</strong>, our team delivers high-quality flooring solutions across the entire Dallas–Fort Worth area.
                    We serve homeowners and businesses in <a href="<?= e($base_url) ?>flooring-southlake">Southlake</a>,
                    <a href="<?= e($base_url) ?>flooring-keller">Keller</a>,
                    <a href="<?= e($base_url) ?>flooring-grapevine">Grapevine</a>,
                    <a href="<?= e($base_url) ?>flooring-colleyville">Colleyville</a>,
                    as well as Frisco, Plano, Dallas, and Fort Worth.
                    With over 20 years of flooring installation experience, we specialize in durable, modern flooring
                    built for Texas homes.
                </p>

                <h3>Full-Service Flooring Installation for Homes & Businesses</h3>

                <p>
                    Our flooring services include <a
                        href="<?= e($base_url) ?>services/hardwood-flooring-installation">hardwood flooring
                        installation</a>,
                    <a href="<?= e($base_url) ?>services/luxury-vinyl-plank-installation">luxury vinyl plank (LVP)
                        flooring</a>,
                    <a href="<?= e($base_url) ?>services/tile-and-stone-flooring">tile and stone flooring</a>,
                    <a href="<?= e($base_url) ?>services/laminate-flooring-installation">laminate flooring
                        installation</a>,
                    and professional <a href="<?= e($base_url) ?>services/hardwood-refinishing-and-sanding">floor
                        refinishing services</a>.
                    Every project is handled by trained installers who ensure precision, durability, and long-term
                    performance.
                </p>

                <h3>Why Dallas Homes Need Professional Flooring Installation</h3>

                <p>
                    The Dallas–Fort Worth climate includes extreme heat, humidity changes, and shifting soil conditions
                    that affect flooring stability.
                    That’s why improper installation often leads to warping, gaps, or premature damage.
                    We solve this by using proper subfloor preparation, moisture control techniques, and
                    industry-approved installation methods designed specifically for Texas conditions.
                </p>

                <h3>Affordable Flooring Installation with Honest Pricing</h3>

                <p>
                    We provide transparent and competitive flooring installation pricing with no hidden costs.
                    Average installed rates range from $4–$10/sq ft for LVP, $7–$14/sq ft for hardwood, and $8–$18/sq ft
                    for tile flooring.
                    Every quote includes material guidance, labor, and standard preparation work.
                    <a href="<?= e($base_url) ?>contact">Get your free flooring estimate in Dallas TX</a> today with
                    fast response times.
                </p>

            </div>

            <!-- SIDE PANEL -->
            <aside class="seo-copy__side">

                <h3 class="seo-copy__side-title">
                    <i class="fa-solid fa-circle-check"></i> Why Choose Our Flooring Services
                </h3>

                <ul class="seo-copy__list">
                    <li><strong>Licensed flooring contractors</strong> in Dallas–Fort Worth</li>
                    <li><strong>Free in-home flooring estimates</strong> across all DFW cities</li>
                    <li><strong>High-quality materials</strong> for hardwood, vinyl & tile</li>
                    <li><strong>Experienced installation crews</strong> (no subcontractors)</li>
                    <li><strong>Precise subfloor preparation</strong> for long-term durability</li>
                    <li><strong>Fast scheduling & reliable service</strong></li>
                    <li><strong>Workmanship warranty included</strong></li>
                </ul>

                <a class="seo-copy__cta" href="<?= e($base_url) ?>contact">
                    Request Free Estimate <i class="fa-solid fa-arrow-right"></i>
                </a>

            </aside>

        </div>
    </div>
</section>
<style>
    .seo-copy {
        padding: 90px 0;
        background: #ffffff;
    }

    .seo-copy__grid {
        display: grid;
        grid-template-columns: 1.7fr 1fr;
        gap: 50px;
        align-items: flex-start;
    }

    .seo-copy__main h2.seo-copy__title {
        margin: 0 0 20px;
        color: #0d0d0d;
        font-size: clamp(26px, 3.2vw, 34px);
        font-weight: 700;
        line-height: 1.22;
        letter-spacing: -0.015em;
    }

    .seo-copy__lead {
        font-size: 17px;
        line-height: 1.8;
        color: #2a2a2a;
        margin: 0 0 28px;
    }

    .seo-copy__main h3 {
        margin: 28px 0 12px;
        color: #0d0d0d;
        font-size: 20px;
        font-weight: 700;
        letter-spacing: -0.005em;
    }

    .seo-copy__main p {
        margin: 0 0 18px;
        color: #404040;
        font-size: 16px;
        line-height: 1.8;
    }

    .seo-copy__main a {
        color: #95702c;
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .seo-copy__main a:hover {
        color: #b28333;
    }

    .seo-copy__side {
        position: sticky;
        top: 110px;
        background: linear-gradient(135deg, #faf6ed 0%, #fff 60%);
        border: 1px solid #ece5d6;
        border-radius: 16px;
        padding: 28px 26px;
    }

    .seo-copy__side-title {
        margin: 0 0 16px;
        color: #0d0d0d;
        font-size: 17px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .seo-copy__side-title i {
        color: #b28333;
        font-size: 16px;
    }

    .seo-copy__list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .seo-copy__list li {
        font-size: 13.5px;
        line-height: 1.6;
        color: #404040;
        padding: 10px 0;
        border-bottom: 1px solid #ece5d6;
        position: relative;
        padding-left: 22px;
    }

    .seo-copy__list li:last-child {
        border-bottom: none;
    }

    .seo-copy__list li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 16px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #b28333;
    }

    .seo-copy__list li strong {
        color: #0d0d0d;
        font-weight: 700;
    }

    .seo-copy__cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 18px;
        padding: 12px 22px;
        background: #b28333;
        color: #fff !important;
        border-radius: 999px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.15s, gap 0.2s;
    }

    .seo-copy__cta:hover {
        background: #95702c;
        gap: 12px;
    }

    @media (max-width: 900px) {
        .seo-copy__grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .seo-copy__side {
            position: static;
        }
    }

    @media (max-width: 600px) {
        .seo-copy {
            padding: 60px 0 50px;
        }

        .seo-copy__lead {
            font-size: 16px;
        }

        .seo-copy__main p {
            font-size: 15.5px;
        }
    }
</style>
<!-- End SEO content -->


<!-- Testimonials / Reviews — schema-friendly social proof -->
<?php
$homeTestimonials = [];
$ratingTotals = ['count' => 0, 'sum' => 0];
if (!empty($pdo)) {
    try {
        // Show 3 published reviews, randomized each page load so visitors see fresh content.
        $homeTestimonials = $pdo->query("SELECT id, name, location, rating, SUBSTRING_INDEX(quote, ' [ip:', 1) AS quote, service, review_date FROM testimonials WHERE is_published = 1 ORDER BY RAND() LIMIT 3")->fetchAll();
        $aggr = $pdo->query("SELECT COUNT(*) AS c, SUM(rating) AS s FROM testimonials WHERE is_published = 1")->fetch();
        if ($aggr) {
            $ratingTotals['count'] = (int) $aggr['c'];
            $ratingTotals['sum'] = (float) $aggr['s'];
        }
    } catch (Throwable $e) {
    }
}
$avgRating = $ratingTotals['count'] > 0 ? round($ratingTotals['sum'] / $ratingTotals['count'], 1) : null;
?>
<?php if ($homeTestimonials): ?>
    <section class="reviews-block">
        <div class="auto-container">
            <div class="sec-title centered">
                <div class="sec-title_title"><i class="flaticon-wood-1"></i> Reviews</div>
                <h2 class="sec-title_heading">What our DFW customers say</h2>
                <?php if ($avgRating): ?>
                    <p class="reviews-block__aggr">
                        <span class="reviews-block__stars" aria-hidden="true">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-solid fa-star<?= $i <= round($avgRating) ? '' : '-half-stroke' ?>"></i>
                            <?php endfor; ?>
                        </span>
                        <strong><?= e($avgRating) ?></strong> / 5 from <strong><?= (int) $ratingTotals['count'] ?></strong>
                        verified reviews
                    </p>
                <?php endif; ?>
            </div>

            <div class="reviews-block__grid">
                <?php foreach ($homeTestimonials as $t): ?>
                    <article class="review-card" itemscope itemtype="https://schema.org/Review">
                        <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/LocalBusiness" style="display:none">
                            <meta itemprop="name" content="Southlake Floors TX">
                        </div>
                        <div class="review-card__stars" role="img" aria-label="<?= (int) $t['rating'] ?> out of 5 stars"
                            itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                            <meta itemprop="ratingValue" content="<?= (int) $t['rating'] ?>">
                            <meta itemprop="bestRating" content="5">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fa-solid fa-star<?= $i <= (int) $t['rating'] ? '' : '-stroke' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <blockquote class="review-card__quote" itemprop="reviewBody">
                            "<?= e($t['quote']) ?>"
                        </blockquote>
                        <div class="review-card__who">
                            <span class="review-card__avatar"
                                aria-hidden="true"><?= e(strtoupper(mb_substr($t['name'], 0, 1))) ?></span>
                            <div>
                                <div class="review-card__name" itemprop="author" itemscope itemtype="https://schema.org/Person">
                                    <span itemprop="name"><?= e($t['name']) ?></span></div>
                                <div class="review-card__loc">
                                    <?php if ($t['location']): ?>            <?= e($t['location']) ?>        <?php endif; ?>
                                    <?php if ($t['service']): ?> · <?= e($t['service']) ?><?php endif; ?>
                                </div>
                            </div>
                            <?php if ($t['review_date']): ?>
                                <time class="review-card__date" datetime="<?= e($t['review_date']) ?>"
                                    itemprop="datePublished"><?= e(pretty_date($t['review_date'], 'M Y')) ?></time>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="reviews-block__actions">
                <a href="<?= e($base_url) ?>reviews" class="reviews-block__btn reviews-block__btn--ghost">
                    <i class="fa-solid fa-comments"></i> Read all reviews
                </a>
                <a href="<?= e($base_url) ?>leave-review" class="reviews-block__btn reviews-block__btn--primary">
                    <i class="fa-solid fa-pen-to-square"></i> Worked with us? Leave a review
                </a>
            </div>
        </div>
    </section>
    <style>
        .reviews-block {
            padding: 90px 0 80px;
            background: #ffffff;
        }

        .reviews-block__actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 40px;
        }

        .reviews-block__btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 26px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background 0.15s, color 0.15s, border-color 0.15s, transform 0.15s;
        }

        .reviews-block__btn--primary {
            background: #b28333;
            color: #fff !important;
            border: 1.5px solid #b28333;
        }

        .reviews-block__btn--primary:hover {
            background: #95702c;
            border-color: #95702c;
            color: #fff !important;
            transform: translateY(-1px);
        }

        .reviews-block__btn--ghost {
            background: #fff;
            color: #0d0d0d !important;
            border: 1.5px solid #ece5d6;
        }

        .reviews-block__btn--ghost:hover {
            background: #faf6ed;
            border-color: #b28333;
            color: #95702c !important;
        }

        @media (hover: none),
        (pointer: coarse) {
            .reviews-block__btn--primary:hover {
                transform: none;
            }
        }

        .reviews-block__aggr {
            margin: 14px 0 0;
            color: #5a5a5a;
            font-size: 14.5px;
        }

        .reviews-block__aggr strong {
            color: #0d0d0d;
        }

        .reviews-block__stars {
            color: #b28333;
            margin-right: 10px;
            letter-spacing: 1px;
        }

        .reviews-block__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 22px;
            margin-top: 36px;
        }

        .review-card {
            background: #fff;
            border: 1px solid #ece5d6;
            border-radius: 14px;
            padding: 24px 24px 22px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 14px rgba(13, 13, 13, 0.04);
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }

        .review-card:hover {
            transform: translateY(-3px);
            border-color: #d6c8a0;
            box-shadow: 0 14px 28px rgba(13, 13, 13, 0.06);
        }

        .review-card__stars {
            color: #b28333;
            font-size: 14px;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .review-card__quote {
            margin: 0 0 18px;
            padding: 0;
            border: none;
            color: #2a2a2a;
            font-size: 15px;
            line-height: 1.65;
            font-style: italic;
            flex: 1;
            word-break: break-word;
            overflow-wrap: anywhere;
            hyphens: auto;
        }

        .review-card__who {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid #f0e9d9;
        }

        .review-card__avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #b28333;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex: none;
        }

        .review-card__name {
            font-weight: 700;
            color: #0d0d0d;
            font-size: 14px;
        }

        .review-card__loc {
            font-size: 12.5px;
            color: #5a5a5a;
        }

        .review-card__date {
            margin-left: auto;
            font-size: 12px;
            color: #95702c;
            font-weight: 600;
        }

        @media (hover: none),
        (pointer: coarse) {
            .review-card:hover {
                transform: none;
                box-shadow: 0 4px 14px rgba(13, 13, 13, 0.04);
            }
        }

        @media (max-width: 600px) {
            .reviews-block {
                padding: 60px 0 50px;
            }

            .reviews-block__grid {
                grid-template-columns: 1fr;
                gap: 16px;
                margin-top: 26px;
            }

            .review-card {
                padding: 20px;
            }
        }
    </style>
<?php endif; ?>
<!-- End Testimonials -->


<!-- Projects One -->
<?php
$homeProjects = [];
if (!empty($pdo)) {
    try {
        $stmt = $pdo->query("SELECT id, title, slug, category, cover_image, cover_thumb FROM projects WHERE is_published = 1 ORDER BY COALESCE(project_date, created_at) DESC, id DESC LIMIT 4");
        $homeProjects = $stmt->fetchAll();
    } catch (Throwable $e) {
        $homeProjects = [];
    }
}
?>
<?php if ($homeProjects): ?>
    <style>
        .home-projects {
            position: relative;
            padding: 100px 0 80px;
            background: #fff;
        }

        .home-projects__grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 26px;
        }

        @media (max-width: 1199px) {
            .home-projects__grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 991px) {
            .home-projects__grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 560px) {
            .home-projects__grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .home-project-card {
            display: block;
            color: inherit;
            text-decoration: none;
            background: #fff;
            border: 1px solid #efe4d6;
            border-radius: 8px;
            overflow: hidden;
            transition: box-shadow .3s ease, transform .3s ease;
        }

        .home-project-card:hover {
            box-shadow: 0 12px 28px rgba(28, 13, 0, .12);
            transform: translateY(-3px);
            color: inherit;
            text-decoration: none;
        }

        .home-project-card__media {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #f5ebde;
        }

        .home-project-card__media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .5s ease;
        }

        .home-project-card:hover .home-project-card__media img {
            transform: scale(1.06);
        }

        .home-project-card__body {
            padding: 16px 18px 18px;
        }

        .home-project-card__cat {
            font-size: 11.5px;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--main-color, #b28333);
            font-weight: 600;
        }

        .home-project-card__title {
            margin: 6px 0 0;
            font-size: 18px;
            font-weight: 600;
            color: #1c0d00;
            line-height: 1.35;
        }

        .home-project-card:hover .home-project-card__title {
            color: var(--main-color, #b28333);
        }
    </style>
    <section class="home-projects">
        <div class="auto-container">
            <div class="sec-title centered">
                <div class="sec-title_title"><i class="flaticon-wood-1"></i> Project</div>
                <h2 class="sec-title_heading text-dark">Recent Projects <br> We're Proud Of</h2>
            </div>
            <div class="home-projects__grid">

                <?php foreach ($homeProjects as $p):
                    $imgSrc = $p['cover_image'] ?: $p['cover_thumb'];
                    $link = 'projects/' . rawurlencode($p['slug']); ?>
                    <a class="home-project-card" href="<?= e($link) ?>">
                        <div class="home-project-card__media">
                            <img src="<?= e(asset_url($imgSrc ?: 'assets/images/gallery/1.jpg')) ?>" alt="<?= e($p['title']) ?>"
                                loading="lazy">
                        </div>
                        <div class="home-project-card__body">
                            <div class="home-project-card__cat"><?= e(ucfirst($p['category'])) ?></div>
                            <h3 class="home-project-card__title"><?= e($p['title']) ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>

            </div>
        </div>
    </section>
<?php endif; ?>
<!-- End Projects One -->

<!-- Clients Home -->
<?php
ensure_clients_table($pdo);
$__homeClients = [];
try {
    $__homeClients = $pdo->query("SELECT id, name, website_url, logo_path, logo_thumb FROM clients WHERE is_published = 1 ORDER BY sort_order ASC, id ASC LIMIT 4")->fetchAll();
} catch (Throwable $e) {
    $__homeClients = [];
}
?>
<?php if ($__homeClients): ?>
    <section class="clients-home">
        <div class="auto-container">
            <div class="sec-title centered">
                <div class="sec-title_title"><i class="flaticon-wood-1"></i> Our Clients</div>
                <h2 class="sec-title_heading">Trusted by Builders & Homeowners</h2>
            </div>

            <div class="clients-grid">
                <?php foreach ($__homeClients as $c):
                    $logo = $c['logo_path'] ?: $c['logo_thumb'];
                    if (!$logo)
                        continue;
                    $hasUrl = !empty($c['website_url']);
                    $tag = $hasUrl ? 'a' : 'div';
                    ?>
                    <<?= $tag ?> class="client-card"
                        <?php if ($hasUrl): ?>href="<?= e($c['website_url']) ?>" target="_blank" rel="noopener"<?php endif; ?>
                        title="<?= e($c['name']) ?>">
                        <div class="client-card__logo">
                            <img src="<?= e(asset_url($logo)) ?>" alt="<?= e($c['name']) ?> logo" loading="lazy">
                        </div>
                        <div class="client-card__name"><?= e($c['name']) ?></div>
                    </<?= $tag ?>>
                <?php endforeach; ?>
            </div>

            <div class="clients-home__cta">
                <a href="clients" class="theme-btn btn-style-one">
                    <span class="btn-wrap">
                        <span class="text-one">View All Clients</span>
                        <span class="text-two">View All Clients</span>
                    </span>
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>
<!-- End Clients Home -->

<!-- Home Contact -->
<?php
$__phone2 = setting('contact_phone', '');
$__addr2 = setting('contact_address', '');
$__email2 = setting('contact_email', 'southlakefloorstx@gmail.com');
?>
<section class="hc">
    <div class="auto-container">
        <div class="hc__wrap">

            <!-- Info Panel -->
            <div class="hc__info">
                <div class="hc__eyebrow"><i class="flaticon-wood-1"></i> Get in Touch</div>
                <h2 class="hc__title">Request Your Free Flooring Estimate</h2>
                <p class="hc__lead">Serving Southlake, Keller, Grapevine, Colleyville, and the greater DFW area. Tell us
                    about your project and we'll follow up within one business day.</p>

                <ul class="hc__items">
                    <?php if ($__phone2): ?>
                        <li class="hc__item">
                            <div class="hc__item-ico"><span class="flaticon-telephone"></span></div>
                            <div>
                                <div class="hc__item-label">Call Anytime</div>
                                <div class="hc__item-value"><a
                                        href="tel:<?= e(tel_href($__phone2)) ?>"><?= e($__phone2) ?></a></div>
                            </div>
                        </li>
                    <?php endif; ?>
                    <li class="hc__item">
                        <div class="hc__item-ico"><span class="flaticon-comment"></span></div>
                        <div>
                            <div class="hc__item-label">Email Us</div>
                            <div class="hc__item-value"><a href="mailto:<?= e($__email2) ?>"><?= e($__email2) ?></a>
                            </div>
                        </div>
                    </li>
                    <?php if ($__addr2): ?>
                        <li class="hc__item">
                            <div class="hc__item-ico"><span class="flaticon-pin"></span></div>
                            <div>
                                <div class="hc__item-label">Service Area</div>
                                <div class="hc__item-value"><?= e($__addr2) ?></div>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Form Panel -->
            <div class="hc__form">
                <h3 class="hc__form-heading">Tell Us About Your Project</h3>
                <p class="hc__form-sub">Share a few details and our team will reach out with recommendations and pricing
                    — no obligation.</p>

                <?php if (!empty($_GET['sent'])): ?>
                    <div class="hc__alert hc__alert--ok">Thank you — your request has been received. We'll be in touch
                        shortly.</div>
                <?php elseif (!empty($_GET['error'])): ?>
                    <div class="hc__alert hc__alert--err"><?= e($_GET['error']) ?></div>
                <?php endif; ?>

                <form method="post" action="sendemail" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="source" value="home">
                    <input type="hidden" name="form_ts" value="<?= time() ?>">
                    <input class="hc__hp" type="text" name="website" tabindex="-1" autocomplete="off"
                        aria-label="Leave this field blank">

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
                            <textarea id="hc-msg" name="message"
                                placeholder="Rooms, approximate square footage, timeline, questions…"></textarea>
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



<!-- Blog One -->
<?php
$homePosts = [];
if (!empty($pdo)) {
    try {
        $stmt = $pdo->query("SELECT id, title, slug, author, category, featured_image, featured_thumb, post_date FROM blog_posts WHERE is_published = 1 ORDER BY post_date DESC, id DESC LIMIT 3");
        $homePosts = $stmt->fetchAll();
    } catch (Throwable $e) {
        $homePosts = [];
    }
}
$blogAnims = ['fadeInLeft', 'fadeInUp', 'fadeInRight'];
?>
<?php if ($homePosts): ?>
    <section class="blog-one">
        <div class="auto-container">
            <div class="sec-title centered">
                <div class="sec-title_title"><i class="flaticon-wood-1"></i> Our Blog</div>
                <h2 class="sec-title_heading">Our Latest News <br> & Articles Post</h2>
            </div>
            <div class="row clearfix">

                <?php foreach ($homePosts as $i => $p):
                    $anim = $blogAnims[$i % count($blogAnims)];
                    $imgSrc = $p['featured_image'] ?: $p['featured_thumb'] ?: 'assets/images/resource/news-1.jpg';
                    $link = 'blog/' . rawurlencode($p['slug']); ?>
                    <!-- News Block One -->
                    <div class="news-block_one col-lg-4 col-md-6 col-sm-12">
                        <div class="news-block_one-inner wow <?= e($anim) ?>" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <div class="news-block_one-image">
                                <img src="<?= e(asset_url($imgSrc)) ?>" alt="<?= e($p['title']) ?>" width="370" height="260"
                                    loading="lazy" />
                                <div class="news-block_one-content">
                                    <div class="news-block_one-title"><?= e($p['category']) ?></div>
                                    <h3 class="news-block_one-heading"><a href="<?= e($link) ?>"><?= e($p['title']) ?></a></h3>
                                    <ul class="news-block_one-meta">
                                        <li><span class="icon fa fa-user"></span>By <?= e($p['author']) ?></li>
                                        <li><span class="icon fa fa-calendar"></span><?= e(pretty_date($p['post_date'])) ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

<?php endif; ?>
<!-- End Blog One -->