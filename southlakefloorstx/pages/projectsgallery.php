<?php
$__site = rtrim($base_url ?? '/', '/');

/* =========================
   SEO META
========================= */
$seo = [
    'title' => 'Flooring Projects Gallery Dallas Fort Worth TX | Hardwood, Vinyl & Tile Installations',
    'description' => 'Browse real completed flooring projects across Dallas, Fort Worth, Plano, Frisco, Keller, Grapevine & all DFW — hardwood flooring, luxury vinyl plank (LVP), tile and laminate installations in real Texas homes.',
    'keywords' => 'flooring projects Dallas TX, flooring gallery DFW, hardwood flooring before after Dallas, vinyl plank flooring installation photos Texas, tile flooring projects Fort Worth, laminate flooring examples DFW',
    'canonical' => $__site . '/projectsgallery',

    'breadcrumbs' => [
        ['name' => 'Home', 'url' => ''],
        ['name' => 'Projects Gallery', 'url' => 'projectsgallery'],
    ],

    'jsonld' => [
        [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            '@id' => $__site . '/projectsgallery#webpage',
            'url' => $__site . '/projectsgallery',
            'name' => 'Flooring Projects Gallery Dallas–Fort Worth TX',
            'description' => 'Real flooring installations including hardwood, vinyl plank, tile, and laminate across DFW homes.',
            'inLanguage' => 'en-US',
            'isPartOf' => ['@id' => $__site . '/#website'],
            'about' => ['@id' => $__site . '/#business']
        ]
    ],
];

/* =========================
   DATA
========================= */
$projects = [];
$categories = [];
$activeCat = trim($_GET['cat'] ?? '');

if (!empty($pdo)) {
    try {

        if ($activeCat !== '') {
            $stmt = $pdo->prepare("
                SELECT id, title, slug, category, cover_image, cover_thumb, location, project_date
                FROM projects
                WHERE is_published = 1 AND category = :c
                ORDER BY COALESCE(project_date, created_at) DESC, id DESC
            ");
            $stmt->execute([':c' => $activeCat]);
            $projects = $stmt->fetchAll();
        } else {
            $stmt = $pdo->query("
                SELECT id, title, slug, category, cover_image, cover_thumb, location, project_date
                FROM projects
                WHERE is_published = 1
                ORDER BY COALESCE(project_date, created_at) DESC, id DESC
            ");
            $projects = $stmt->fetchAll();
        }

        $categories = $pdo->query("
            SELECT category, COUNT(*) AS n
            FROM projects
            WHERE is_published = 1
            GROUP BY category
            ORDER BY n DESC
        ")->fetchAll();

    } catch (Throwable $e) {
        $projects = [];
        $categories = [];
    }
}
?>
<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>
            Real Flooring Projects in Dallas–Fort Worth TX | Hardwood, Vinyl & Tile Installations
        </h1>
        <p class="text-light">
            Browse completed flooring installations across Dallas, Fort Worth, Plano, Frisco, Keller, and Grapevine —
            real hardwood floors, luxury vinyl plank (LVP), tile, and laminate projects in Texas homes.
        </p>

        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li>Projects Gallery</li>
        </ul>

    </div>
</section>
<!-- End Page Title -->

<!-- Gallery One -->
<section class="gallery-one">
    <div class="auto-container">

        <?php if ($categories): ?>
            <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:40px">
                <a href="projectsgallery" class="theme-btn btn-style-<?= $activeCat === '' ? 'two' : 'one' ?>"
                    style="padding:10px 22px">
                    <span class="btn-wrap"><span class="text-one text-light ">All</span><span
                            class="text-two">All</span></span>
                </a>
                <?php foreach ($categories as $c): ?>
                    <a href="projectsgallery?cat=<?= rawurlencode($c['category']) ?>"
                        class="theme-btn btn-style-<?= $activeCat === $c['category'] ? 'two' : 'one' ?>"
                        style="padding:10px 22px">
                        <span class="btn-wrap">
                            <span class="text-one"><?= e(ucfirst($c['category'])) ?> (<?= (int) $c['n'] ?>)</span>
                            <span class="text-two"><?= e(ucfirst($c['category'])) ?> (<?= (int) $c['n'] ?>)</span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <style>
            .gallery-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 28px;
            }

            @media (max-width: 991px) {
                .gallery-grid {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 22px;
                }
            }

            @media (max-width: 560px) {
                .gallery-grid {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }
            }

            .gallery-card {
                background: #fff;
                border: 1px solid #efe4d6;
                border-radius: 8px;
                overflow: hidden;
                transition: box-shadow .3s ease, transform .3s ease;
            }

            .gallery-card:hover {
                box-shadow: 0 12px 28px rgba(28, 13, 0, .12);
                transform: translateY(-3px);
            }

            .gallery-card__media {
                position: relative;
                width: 100%;
                aspect-ratio: 4 / 3;
                overflow: hidden;
                background: #f5ebde;
            }

            .gallery-card__media img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform .5s ease;
            }

            .gallery-card:hover .gallery-card__media img {
                transform: scale(1.06);
            }

            .gallery-card__search {
                position: absolute;
                top: 12px;
                right: 12px;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: grid;
                place-items: center;
                color: #fff;
                background: rgba(28, 13, 0, .55);
                font-size: 14px;
                opacity: 0;
                transition: opacity .3s ease, background .2s ease;
                text-decoration: none;
                font-family: "flaticon_fllopi-icons";
                z-index: 2;
            }

            .gallery-card__search:hover {
                background: var(--main-color, #b28333);
                color: #fff;
            }

            .gallery-card:hover .gallery-card__search {
                opacity: 1;
            }

            .gallery-card__body {
                padding: 16px 18px 18px;
            }

            .gallery-card__cat {
                font-size: 11.5px;
                letter-spacing: 1.4px;
                text-transform: uppercase;
                color: var(--main-color, #b28333);
                font-weight: 600;
            }

            .gallery-card__title {
                margin: 6px 0 0;
                font-size: 18px;
                font-weight: 600;
                line-height: 1.35;
            }

            .gallery-card__title a {
                color: #1c0d00;
                text-decoration: none;
            }

            .gallery-card:hover .gallery-card__title a {
                color: var(--main-color, #b28333);
            }
        </style>
        <?php if (!$projects): ?>
            <div class="empty-state">
                <div class="empty-state__icon"><i class="flaticon-wood-1"></i></div>
                <h3 class="empty-state__title">No Projects to Display Yet</h3>
                <p class="empty-state__text">Check back soon — we add new flooring projects regularly. In the meantime,
                    explore our services or request a free in-home estimate.</p>
                <div class="empty-state__actions">
                    <a href="flooringservices" class="theme-btn btn-style-one">
                        <span class="btn-wrap">
                            <span class="text-one">View Our Services</span>
                            <span class="text-two">View Our Services</span>
                        </span>
                    </a>
                    <?php $__phoneP = setting('contact_phone', '');
                    if ($__phoneP): ?>
                        <a href="tel:<?= e(tel_href($__phoneP)) ?>" class="empty-state__phone">
                            <i class="flaticon-telephone"></i> <?= e($__phoneP) ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($projects as $p):
                    $imgSrc = $p['cover_image'] ?: $p['cover_thumb'] ?: 'assets/images/gallery/21.jpg';
                    $link = 'projects/' . rawurlencode($p['slug']); ?>
                    <div class="gallery-card">
                        <div class="gallery-card__media">
                            <a href="<?= e($link) ?>"><img src="<?= e(asset_url($imgSrc)) ?>" alt="<?= e($p['title']) ?>"
                                    loading="lazy"></a>
                            <a class="gallery-card__search lightbox-image flaticon-search-interface-symbol"
                                href="<?= e(asset_url($imgSrc)) ?>" title="<?= e($p['title']) ?>" aria-label="View image"></a>
                        </div>
                        <div class="gallery-card__body">
                            <div class="gallery-card__cat"><?= e(ucfirst($p['category'])) ?><?php if ($p['location']): ?> ·
                                    <?= e($p['location']) ?>        <?php endif; ?></div>
                            <h4 class="gallery-card__title"><a href="<?= e($link) ?>"><?= e($p['title']) ?></a></h4>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
<!-- End Gallery One -->