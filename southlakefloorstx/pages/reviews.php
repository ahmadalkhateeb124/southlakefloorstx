<?php
$__site = rtrim($base_url ?? '/', '/');

// Pull all published testimonials.
$reviews = [];
$aggr    = ['count' => 0, 'avg' => 0];
$cities  = [];
if (!empty($pdo)) {
    try {
        // SUBSTRING_INDEX strips the private "[ip:…][email:…]" suffix that the
        // submission handler appends — keeps moderation metadata out of the public view.
        $reviews = $pdo->query("SELECT id, name, location, rating, SUBSTRING_INDEX(quote, ' [ip:', 1) AS quote, service, review_date FROM testimonials WHERE is_published = 1 ORDER BY sort_order ASC, id DESC")->fetchAll();
        $stat = $pdo->query("SELECT COUNT(*) AS c, AVG(rating) AS a FROM testimonials WHERE is_published = 1")->fetch();
        if ($stat) {
            $aggr['count'] = (int)$stat['c'];
            $aggr['avg']   = $stat['a'] ? round((float)$stat['a'], 1) : 0;
        }
        // Distinct city set for the filter chips.
        foreach ($reviews as $r) {
            $loc = trim((string)$r['location']);
            if ($loc !== '' && !in_array($loc, $cities, true)) $cities[] = $loc;
        }
    } catch (Throwable $e) {}
}

$filterCity = trim($_GET['city'] ?? '');

$seo = [
    'title'       => 'Customer Reviews | Southlake Floors TX (' . ($aggr['avg'] ?: '5.0') . '★)',
    'description' => 'Real reviews from DFW homeowners about our hardwood, vinyl, tile, and laminate flooring installation. ' . ($aggr['avg'] ?: '5.0') . ' stars from ' . ($aggr['count'] ?: 'verified') . ' verified reviews.',
    'keywords'    => 'Southlake Floors reviews, DFW flooring contractor reviews, customer testimonials, Texas flooring company reviews',
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => ''],
        ['name' => 'Reviews', 'url' => 'reviews'],
    ],
    'jsonld' => [
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'WebPage',
            '@id'        => $__site . '/reviews#webpage',
            'url'        => $__site . '/reviews',
            'name'       => 'Customer Reviews — Southlake Floors TX',
            'description'=> ($aggr['count'] ? $aggr['avg'] . '★ across ' . $aggr['count'] . ' reviews. ' : '') . 'Real DFW homeowner feedback on flooring installations.',
            'isPartOf'   => ['@id' => $__site . '/#website'],
            'about'      => ['@id' => $__site . '/#business'],
            'inLanguage' => 'en-US',
        ],
    ],
];
?>

<style>
/* Aggregate banner under the standard page-title hero */
.rv-aggr {
    text-align: center;
    background: linear-gradient(135deg, #ffffff 0%, #ffffff 60%);
    padding: 36px 24px;
    border-bottom: 1px solid #ece5d6;
}
.rv-aggr__stars { color: #b28333; font-size: 24px; letter-spacing: 5px; margin-bottom: 6px; }
.rv-aggr__avg { color: #0d0d0d; font-size: 18px; font-weight: 700; }
.rv-aggr__avg strong { font-size: 32px; color: #b28333; margin-right: 6px; letter-spacing: -0.02em; }
.rv-aggr__count { color: #6a6a6a; font-size: 13px; margin-top: 4px; letter-spacing: 0.04em; }
.rv-aggr__lead { max-width: 600px; margin: 16px auto 0; font-size: 15px; color: #404040; line-height: 1.6; }

.rv-page { background: #ffffff; padding: 50px 0 80px; }
.rv-wrap { max-width: 1170px; margin: 0 auto; padding: 0 24px; }

.rv-filters {
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 14px;
    padding: 18px 22px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 28px;
    box-shadow: 0 4px 14px rgba(13,13,13,0.04);
}
.rv-filters__label { font-size: 13px; font-weight: 600; color: #6a6a6a; margin-right: 4px; }
.rv-filters a {
    display: inline-block;
    padding: 7px 14px;
    border-radius: 999px;
    background: #faf6ed;
    color: #95702c;
    font-size: 12.5px;
    font-weight: 500;
    text-decoration: none;
    border: 1.5px solid transparent;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}
.rv-filters a:hover { background: #efe4cc; }
.rv-filters a.is-active { background: #b28333; color: #fff; border-color: #b28333; }

.rv-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 22px;
}
.rv-card {
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 14px;
    padding: 26px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 14px rgba(13,13,13,0.04);
    transition: transform .2s, box-shadow .2s, border-color .2s;
}
.rv-card:hover {
    transform: translateY(-3px);
    border-color: #d6c8a0;
    box-shadow: 0 14px 28px rgba(13,13,13,0.07);
}
.rv-card__stars { color: #b28333; letter-spacing: 1px; margin-bottom: 14px; font-size: 15px; }
.rv-card__quote {
    margin: 0 0 18px;
    color: #2a2a2a;
    font-size: 15px;
    line-height: 1.65;
    font-style: italic;
    flex: 1;
    word-break: break-word;
    overflow-wrap: anywhere;
    hyphens: auto;
}
.rv-card__who { display: flex; align-items: center; gap: 12px; padding-top: 16px; border-top: 1px solid #f0e9d9; }
.rv-card__avatar { width: 40px; height: 40px; border-radius: 50%; background: #b28333; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex: none; font-size: 15px; }
.rv-card__name { font-weight: 700; color: #0d0d0d; font-size: 14.5px; }
.rv-card__loc { font-size: 12.5px; color: #8b8b8b; }
.rv-card__meta { margin-left: auto; text-align: right; }
.rv-card__date { font-size: 12px; color: #95702c; font-weight: 600; }
.rv-card__service { font-size: 11.5px; color: #6a6a6a; margin-top: 2px; }

.rv-empty {
    text-align: center;
    padding: 60px 30px;
    background: #fff;
    border: 1px dashed #d6c8a0;
    border-radius: 14px;
    color: #6a6a6a;
}

.rv-cta {
    margin-top: 50px;
    background: linear-gradient(135deg, #faf6ed 0%, #fff 60%);
    border: 1px solid #d6c8a0;
    border-radius: 16px;
    padding: 36px;
    text-align: center;
}
.rv-cta h2 { color: #0d0d0d; font-size: 24px; margin: 0 0 10px; font-weight: 700; }
.rv-cta p { color: #5a5a5a; margin: 0 0 18px; font-size: 15px; line-height: 1.6; }
.rv-cta__btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 26px;
    background: #b28333;
    color: #fff !important;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.15s;
}
.rv-cta__btn:hover { background: #95702c; }

@media (hover: none), (pointer: coarse) {
    .rv-card:hover { transform: none; box-shadow: 0 4px 14px rgba(13,13,13,0.04); }
}
@media (max-width: 600px) {
    .rv-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Page Title — uses the site's standard hero so it sits below the sticky header -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>Flooring Installation Reviews — DFW Homeowners &amp; Builders</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li>Reviews</li>
        </ul>
    </div>
</section>

<?php if ($aggr['count']): ?>
<section class="rv-aggr">
    <div class="rv-aggr__stars"><?= str_repeat('★', max(1, (int)round($aggr['avg']))) ?><?= str_repeat('☆', 5 - max(1, (int)round($aggr['avg']))) ?></div>
    <div class="rv-aggr__avg"><strong><?= e((string)$aggr['avg']) ?></strong>/ 5</div>
    <div class="rv-aggr__count">Based on <?= (int)$aggr['count'] ?> verified DFW reviews</div>
    <p class="rv-aggr__lead">Real feedback from real homeowners across Southlake, Frisco, Plano, Keller, and the wider Dallas–Fort Worth area.</p>
</section>
<?php endif; ?>

<section class="rv-page">
    <div class="rv-wrap">

        <?php if ($cities): ?>
        <div class="rv-filters">
            <span class="rv-filters__label"><i class="fa-solid fa-filter"></i> Filter by city:</span>
            <a href="<?= e($base_url) ?>reviews" class="<?= $filterCity === '' ? 'is-active' : '' ?>">All</a>
            <?php foreach ($cities as $c): ?>
                <a href="<?= e($base_url) ?>reviews?city=<?= rawurlencode($c) ?>" class="<?= $filterCity === $c ? 'is-active' : '' ?>"><?= e($c) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php
        $shown = array_filter($reviews, function ($r) use ($filterCity) {
            return $filterCity === '' || trim((string)$r['location']) === $filterCity;
        });
        if (!$shown): ?>
        <div class="rv-empty">
            No reviews match this filter yet.
            <?php if ($filterCity !== ''): ?>
            <br><br><a href="<?= e($base_url) ?>reviews" style="color:#b28333;font-weight:600;">View all reviews</a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="rv-grid">
            <?php foreach ($shown as $r): ?>
            <article class="rv-card" itemscope itemtype="https://schema.org/Review">
                <div itemprop="itemReviewed" itemscope itemtype="https://schema.org/LocalBusiness" style="display:none">
                    <meta itemprop="name" content="Southlake Floors TX">
                </div>
                <div class="rv-card__stars" aria-label="<?= (int)$r['rating'] ?> out of 5 stars" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                    <meta itemprop="ratingValue" content="<?= (int)$r['rating'] ?>">
                    <meta itemprop="bestRating" content="5">
                    <?= str_repeat('★', (int)$r['rating']) ?><?= str_repeat('☆', 5 - (int)$r['rating']) ?>
                </div>
                <blockquote class="rv-card__quote" itemprop="reviewBody">
                    "<?= e($r['quote']) ?>"
                </blockquote>
                <div class="rv-card__who">
                    <span class="rv-card__avatar" aria-hidden="true"><?= e(strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
                    <div>
                        <div class="rv-card__name" itemprop="author" itemscope itemtype="https://schema.org/Person"><span itemprop="name"><?= e($r['name']) ?></span></div>
                        <?php if ($r['location']): ?><div class="rv-card__loc"><?= e($r['location']) ?></div><?php endif; ?>
                    </div>
                    <div class="rv-card__meta">
                        <?php if ($r['review_date']): ?>
                        <div class="rv-card__date"><time datetime="<?= e($r['review_date']) ?>" itemprop="datePublished"><?= e(pretty_date($r['review_date'], 'M Y')) ?></time></div>
                        <?php endif; ?>
                        <?php if ($r['service']): ?><div class="rv-card__service"><?= e($r['service']) ?></div><?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="rv-cta">
            <h2>Worked with us before? Tell us how it went.</h2>
            <p>Honest reviews — good or not — make us better. If we did right by you, please share. If something fell short, we want to hear that even more.</p>
            <a class="rv-cta__btn" href="<?= e($base_url) ?>leave-review">
                <i class="fa-solid fa-pen-to-square"></i> Leave a review
            </a>
        </div>

    </div>
</section>
