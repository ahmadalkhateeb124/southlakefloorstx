<?php
$__site = rtrim($base_url ?? '/', '/');
$seo = [
    'title'       => 'Flooring Tips & Guides for Dallas Fort Worth Homeowners | DFW Flooring Blog',
    'description' => 'Expert flooring guides for DFW homeowners — hardwood, LVP, tile & laminate buying tips, installation advice, and care guides from a licensed Dallas Fort Worth contractor.',
    'keywords'    => 'flooring tips Dallas TX, hardwood flooring guide DFW, vinyl plank flooring advice Fort Worth, tile installation guide Texas, flooring blog Dallas Fort Worth, how to choose flooring DFW',
    'jsonld' => [
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'CollectionPage',
            '@id'        => $__site . '/blog#webpage',
            'url'        => $__site . '/blog',
            'name'       => 'Flooring Blog — Southlake Floors TX',
            'description'=> 'Buying guides, install tips, and care advice for hardwood, vinyl, tile and laminate flooring.',
            'isPartOf'   => ['@id' => $__site . '/#website'],
            'about'      => ['@id' => $__site . '/#business'],
            'inLanguage' => 'en-US',
        ],
    ],
];

$perPage = 9;
$pageNum = max(1, (int)($_GET['pg'] ?? 1));
$offset  = ($pageNum - 1) * $perPage;
$search  = trim($_GET['q'] ?? '');
$cat     = trim($_GET['cat'] ?? '');

// Search results, category filters, and paginated pages are thin/duplicate
// content from Google's perspective — noindex them so they don't eat crawl
// budget or compete with the main /blog landing page.
if ($search !== '' || $cat !== '' || $pageNum > 1) {
    $seo['noindex']  = true;
    $seo['canonical'] = rtrim($base_url ?? '/', '/') . '/blog';
}

$posts = [];
$total = 0;
$cats  = [];
$totalAll = 0;
if (!empty($pdo)) {
    try {
        $where  = ['is_published = 1'];
        $params = [];
        if ($search !== '') {
            $where[] = '(title LIKE :q OR excerpt LIKE :q OR content LIKE :q OR tags LIKE :q)';
            $params[':q'] = '%' . $search . '%';
        }
        if ($cat !== '') {
            $where[] = 'category = :cat';
            $params[':cat'] = $cat;
        }
        $sqlBase = 'FROM blog_posts WHERE ' . implode(' AND ', $where);

        $cnt = $pdo->prepare('SELECT COUNT(*) ' . $sqlBase);
        $cnt->execute($params);
        $total = (int)$cnt->fetchColumn();

        $stmt = $pdo->prepare("SELECT id, title, slug, excerpt, content, author, category, featured_image, featured_thumb, post_date $sqlBase ORDER BY post_date DESC, id DESC LIMIT $perPage OFFSET $offset");
        $stmt->execute($params);
        $posts = $stmt->fetchAll();

        $cats = $pdo->query("SELECT category, COUNT(*) AS n FROM blog_posts WHERE is_published = 1 AND category IS NOT NULL AND category <> '' GROUP BY category ORDER BY n DESC")->fetchAll();
        $totalAll = (int)$pdo->query("SELECT COUNT(*) FROM blog_posts WHERE is_published = 1")->fetchColumn();
    } catch (Throwable $e) {
        $posts = []; $cats = [];
    }
}
$pages = max(1, (int)ceil($total / $perPage));

$__buildUrl = function ($overrides = []) use ($search, $cat, $pageNum) {
    $qs = array_filter([
        'q'   => $overrides['q']   ?? $search,
        'cat' => $overrides['cat'] ?? $cat,
        'pg'  => $overrides['pg']  ?? null,
    ], fn($v) => $v !== '' && $v !== null);
    return 'blog' . ($qs ? '?' . http_build_query($qs) : '');
};

$featured = null;
$rest     = $posts;
if ($pageNum === 1 && $search === '' && $cat === '' && !empty($posts)) {
    $featured = $posts[0];
    $rest     = array_slice($posts, 1);
}
?>

<style>
/* ===== Journal (blog index) ===== */
.jr-hero {
    background: #0d0d0d;
    color: #fff;
    padding: 220px 24px 110px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.jr-hero::before {
    content: "";
    position: absolute; inset: 0;
    background: radial-gradient(ellipse at top, rgba(178,131,51,0.18), transparent 60%);
    pointer-events: none;
}
.jr-hero__inner { position: relative; max-width: 880px; margin: 0 auto; }
.jr-hero h1 {
    font-family: 'Poppins', sans-serif;
    color: #fff;
    font-size: 52px;
    line-height: 1.12;
    margin: 0 0 18px;
    letter-spacing: -0.01em;
    font-weight: 600;
}
.jr-hero p {
    margin: 0 auto;
    max-width: 560px;
    color: #b8b8b8;
    font-size: 15.5px;
    line-height: 1.6;
}

.jr-wrap { max-width: 1200px; margin: 80px auto; padding: 0 24px; }

/* Section intro */
.jr-intro { text-align: center; margin-bottom: 36px; }
.jr-intro__eyebrow {
    display: inline-block;
    color: #b28333;
    font-size: 12px;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 14px;
}
.jr-intro__eyebrow::before,
.jr-intro__eyebrow::after { content: "—"; margin: 0 8px; color: #b28333; opacity: 0.7; }
.jr-intro h2 {
    font-family: 'Poppins', sans-serif;
    font-size: 36px;
    line-height: 1.2;
    color: #0d0d0d;
    margin: 0 0 10px;
    font-weight: 600;
    letter-spacing: -0.01em;
}
.jr-intro__count { color: #6a6a6a; font-size: 14.5px; margin: 0; }

/* Filters */
.jr-filters {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin: 28px 0 40px;
}
.jr-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 999px;
    background: #faf6ed;
    color: #5a4a2e;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    border: 1px solid transparent;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}
.jr-pill:hover { background: #efe4cc; color: #5a4a2e; }
.jr-pill.is-active {
    background: #0d0d0d;
    color: #fff;
    border-color: #0d0d0d;
}
.jr-pill__n {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    background: rgba(178,131,51,0.18);
    color: #b28333;
    font-size: 11px;
    font-weight: 700;
}
.jr-pill.is-active .jr-pill__n {
    background: #b28333;
    color: #fff;
}

/* Search */
.jr-search {
    max-width: 520px;
    margin: 0 auto 40px;
    display: flex;
    align-items: center;
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 999px;
    padding: 4px 6px 4px 18px;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.jr-search:focus-within {
    border-color: #b28333;
    box-shadow: 0 0 0 4px rgba(178,131,51,0.12);
}
.jr-search i { color: #95702c; font-size: 14px; margin-right: 10px; }
.jr-search input {
    flex: 1; height: 42px;
    border: none; background: transparent; outline: none;
    font-size: 14px; color: #1f1f1f; font-family: inherit;
}
.jr-search input::placeholder { color: #9a9a9a; }
.jr-search button {
    background: #0d0d0d; color: #fff;
    border: none; border-radius: 999px;
    padding: 9px 20px;
    font-size: 13px; font-weight: 600;
    cursor: pointer; transition: background 0.15s;
}
.jr-search button:hover { background: #b28333; }

.jr-meta {
    text-align: center;
    color: #6a6a6a;
    font-size: 13.5px;
    margin: -20px 0 30px;
}
.jr-meta strong { color: #0d0d0d; }
.jr-meta a { color: #b28333; text-decoration: none; font-weight: 600; }

/* Featured card (wide) */
.jr-featured {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 18px;
    overflow: hidden;
    margin-bottom: 36px;
    transition: box-shadow 0.25s, transform 0.25s, border-color 0.25s;
}
.jr-featured:hover {
    box-shadow: 0 24px 48px rgba(13,13,13,0.10);
    border-color: #d6c8a0;
}
.jr-featured__media {
    position: relative;
    overflow: hidden;
    min-height: 320px;
    background: #f4eede;
}
.jr-featured__media img {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}
.jr-featured:hover .jr-featured__media img { transform: scale(1.04); }
.jr-featured__badge {
    position: absolute;
    top: 22px; left: 22px;
    background: #b28333;
    color: #fff;
    font-size: 10.5px;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    font-weight: 700;
    padding: 7px 14px;
    border-radius: 999px;
    z-index: 1;
}
.jr-featured__body {
    padding: 44px 44px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.jr-featured h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 30px;
    line-height: 1.22;
    color: #0d0d0d;
    margin: 0 0 16px;
    font-weight: 600;
    letter-spacing: -0.01em;
}
.jr-featured h3 a { color: inherit; text-decoration: none; }
.jr-featured h3 a:hover { color: #b28333; }
.jr-featured__excerpt {
    color: #5a5a5a;
    font-size: 15px;
    line-height: 1.7;
    margin: 0 0 22px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.jr-featured__row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 24px;
}
.jr-featured__meta {
    list-style: none; margin: 0; padding: 0;
    display: flex; gap: 22px;
    font-size: 12.5px;
    color: #6a6a6a;
    font-weight: 600;
}
.jr-featured__meta li { display: inline-flex; align-items: center; gap: 6px; }
.jr-featured__meta i { color: #b28333; }

.jr-readlink {
    display: inline-flex; align-items: center; gap: 8px;
    color: #0d0d0d;
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    text-decoration: none;
    padding-bottom: 4px;
    border-bottom: 1.5px solid #0d0d0d;
    transition: color 0.15s, border-color 0.15s, gap 0.2s;
}
.jr-readlink:hover { color: #b28333; border-color: #b28333; gap: 12px; }
.jr-readlink i { font-size: 11px; transition: transform 0.2s; }

/* Card grid */
.jr-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 28px;
}
.jr-card {
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 18px;
    overflow: hidden;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
}
.jr-card:hover {
    transform: translateY(-4px);
    border-color: #d6c8a0;
    box-shadow: 0 18px 36px rgba(13,13,13,0.08);
}
.jr-card__media {
    position: relative;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #f4eede;
    display: block;
}
.jr-card__media img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
    transition: transform 0.45s;
}
.jr-card:hover .jr-card__media img { transform: scale(1.06); }
.jr-card__cat {
    position: absolute;
    top: 14px; left: 14px;
    background: rgba(13,13,13,0.85);
    backdrop-filter: blur(6px);
    color: #fff;
    font-size: 10px;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 999px;
    text-decoration: none;
    z-index: 1;
}
.jr-card__cat:hover { background: #b28333; color: #fff; }

.jr-card__body {
    padding: 22px 24px 26px;
    flex: 1;
    display: flex;
    flex-direction: column;
}
.jr-card__meta {
    list-style: none; margin: 0 0 12px; padding: 0;
    display: flex; gap: 18px;
    font-size: 12px;
    color: #8b8b8b;
    font-weight: 600;
}
.jr-card__meta li { display: inline-flex; align-items: center; gap: 5px; }
.jr-card__meta i { color: #b28333; font-size: 11px; }

.jr-card h2.jr-card__title {
    margin: 0 0 12px;
    font-family: 'Poppins', sans-serif;
    color: #0d0d0d;
    font-size: 20px;
    font-weight: 600;
    line-height: 1.32;
    letter-spacing: -0.005em;
}
.jr-card h2.jr-card__title a { color: inherit; text-decoration: none; }
.jr-card h2.jr-card__title a:hover { color: #b28333; }

.jr-card__excerpt {
    margin: 0 0 18px;
    color: #5a5a5a;
    font-size: 13.5px;
    line-height: 1.65;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Empty */
.jr-empty {
    background: #fff;
    border: 1px dashed #d6c8a0;
    border-radius: 18px;
    padding: 70px 30px;
    text-align: center;
}
.jr-empty__ico {
    width: 68px; height: 68px;
    border-radius: 50%;
    background: #faf6ed;
    color: #b28333;
    margin: 0 auto 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
}
.jr-empty h2 {
    margin: 0 0 8px;
    font-family: 'Poppins', sans-serif;
    color: #0d0d0d; font-size: 24px; font-weight: 600;
}
.jr-empty p {
    margin: 0 auto 24px;
    max-width: 480px;
    color: #6a6a6a;
    font-size: 14.5px; line-height: 1.6;
}
.jr-empty__btn {
    display: inline-block;
    padding: 12px 26px;
    background: #0d0d0d; color: #fff;
    border-radius: 999px;
    font-size: 13px; font-weight: 700;
    letter-spacing: 0.06em;
    text-decoration: none;
    transition: background 0.15s;
}
.jr-empty__btn:hover { background: #b28333; color: #fff; }

/* Pagination */
.jr-pager {
    list-style: none;
    margin: 50px 0 0;
    padding: 0;
    display: flex; flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
}
.jr-pager a, .jr-pager span {
    display: inline-flex;
    align-items: center; justify-content: center;
    min-width: 40px; height: 40px;
    padding: 0 14px;
    border: 1px solid #ece5d6;
    border-radius: 10px;
    background: #fff;
    color: #1f1f1f;
    font-size: 13.5px; font-weight: 600;
    text-decoration: none;
    transition: all 0.15s;
}
.jr-pager a:hover {
    background: #faf6ed;
    border-color: #b28333;
    color: #95702c;
}
.jr-pager .is-active {
    background: #0d0d0d;
    border-color: #0d0d0d;
    color: #fff;
}
.jr-pager .jr-next { gap: 6px; }

/* Touch */
@media (hover: none), (pointer: coarse) {
    .jr-card:hover, .jr-featured:hover { transform: none; box-shadow: none; }
    .jr-card:hover .jr-card__media img,
    .jr-featured:hover .jr-featured__media img { transform: none; }
    .jr-readlink:hover { gap: 8px; }
}

@media (max-width: 900px) {
    .jr-featured { grid-template-columns: 1fr; }
    .jr-featured__media { min-height: 260px; aspect-ratio: 16 / 10; }
    .jr-featured__body { padding: 30px 26px 32px; }
    .jr-featured h3 { font-size: 24px; }
}
@media (max-width: 600px) {
    .jr-hero { padding: 160px 20px 70px; }
    .jr-hero h1 { font-size: 32px; }
    .jr-wrap { margin: 50px auto; padding: 0 16px; }
    .jr-intro h2 { font-size: 26px; }
    .jr-grid { grid-template-columns: 1fr; gap: 20px; }
    .jr-filters { gap: 6px; }
    .jr-pill { padding: 8px 14px; font-size: 12.5px; }
    .jr-featured__row { gap: 16px; }
    .jr-featured__meta { gap: 16px; font-size: 12px; }
}
</style>

<!-- Hero -->
<section class="jr-hero">
    <div class="jr-hero__inner">
        <h1>Flooring Insights —<br>Buying Guides, Care Tips &amp;<br>DFW Project Stories</h1>
        <p>Expert articles on hardwood, vinyl plank, tile and laminate flooring from licensed Dallas–Fort Worth professionals.</p>
    </div>
</section>

<div class="jr-wrap">

    <!-- Intro -->
    <div class="jr-intro">
        <span class="jr-intro__eyebrow">Journal</span>
        <h2>Stories, guides &amp; expertise.</h2>
        <p class="jr-intro__count">
            <?php if ($totalAll > 0): ?>
                <?= (int)$totalAll ?> article<?= $totalAll === 1 ? '' : 's' ?> on flooring, installation, care and design.
            <?php else: ?>
                Buying guides, install tips and care advice from DFW flooring pros.
            <?php endif; ?>
        </p>
    </div>

    <!-- Search -->
    <form class="jr-search" method="get" action="<?= e($base_url) ?>blog" role="search" aria-label="Search articles">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search articles…" aria-label="Search articles">
        <?php if ($cat !== ''): ?><input type="hidden" name="cat" value="<?= e($cat) ?>"><?php endif; ?>
        <button type="submit">Search</button>
    </form>

    <!-- Category pills -->
    <?php if ($cats): ?>
    <nav class="jr-filters" aria-label="Filter by category">
        <a href="<?= e($__buildUrl(['cat' => ''])) ?>" class="jr-pill <?= $cat === '' ? 'is-active' : '' ?>">
            All
            <?php if ($totalAll > 0): ?><span class="jr-pill__n"><?= (int)$totalAll ?></span><?php endif; ?>
        </a>
        <?php foreach ($cats as $c): ?>
            <a href="<?= e($__buildUrl(['cat' => $c['category']])) ?>" class="jr-pill <?= $cat === $c['category'] ? 'is-active' : '' ?>">
                <?= e(ucfirst($c['category'])) ?>
                <span class="jr-pill__n"><?= (int)$c['n'] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if ($search !== '' || $cat !== ''): ?>
    <p class="jr-meta">
        <strong><?= (int)$total ?></strong> result<?= $total === 1 ? '' : 's' ?>
        <?php if ($search !== ''): ?> for "<strong><?= e($search) ?></strong>"<?php endif; ?>
        <?php if ($cat !== ''): ?> in <strong><?= e(ucfirst($cat)) ?></strong><?php endif; ?>
        · <a href="<?= e($base_url) ?>blog">Clear filters</a>
    </p>
    <?php endif; ?>

    <?php if (!$posts): ?>
        <div class="jr-empty">
            <div class="jr-empty__ico"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h2><?= ($search !== '' || $cat !== '') ? 'No articles match your filters' : 'No blog posts yet' ?></h2>
            <p>
                <?= ($search !== '' || $cat !== '')
                    ? 'Try different keywords or browse all posts.'
                    : 'Check back soon — we publish new flooring tips, guides and project stories regularly.' ?>
            </p>
            <?php if ($search !== '' || $cat !== ''): ?>
                <a class="jr-empty__btn" href="<?= e($base_url) ?>blog">View all posts</a>
            <?php else: ?>
                <a class="jr-empty__btn" href="<?= e($base_url) ?>flooringservices">Explore our services</a>
            <?php endif; ?>
        </div>
    <?php else: ?>

        <?php
        $renderMeta = function ($p) {
            $__plain = trim(strip_tags((string)$p['content']));
            $__words = $__plain === '' ? 0 : str_word_count($__plain);
            return max(1, (int)round($__words / 200));
        };
        ?>

        <?php if ($featured):
            $fImg  = $featured['featured_image'] ?: $featured['featured_thumb'] ?: 'assets/images/resource/news-10.jpg';
            $fLink = $base_url . 'blog/' . rawurlencode($featured['slug']);
            $fExc  = $featured['excerpt'] ?: excerpt_of($featured['content'], 240);
            $fMin  = $renderMeta($featured);
            ?>
            <article class="jr-featured">
                <a href="<?= e($fLink) ?>" class="jr-featured__media" aria-label="<?= e($featured['title']) ?>">
                    <span class="jr-featured__badge">Featured Story</span>
                    <img src="<?= e(asset_url($fImg)) ?>" alt="<?= e($featured['title']) ?>" loading="lazy">
                </a>
                <div class="jr-featured__body">
                    <h3><a href="<?= e($fLink) ?>"><?= e($featured['title']) ?></a></h3>
                    <p class="jr-featured__excerpt"><?= e($fExc) ?></p>
                    <div class="jr-featured__row">
                        <ul class="jr-featured__meta">
                            <?php if (!empty($featured['post_date'])): ?>
                                <li><i class="fa-solid fa-calendar"></i><?= e(pretty_date($featured['post_date'])) ?></li>
                            <?php endif; ?>
                            <li><i class="fa-solid fa-clock"></i><?= (int)$fMin ?> min read</li>
                        </ul>
                        <a href="<?= e($fLink) ?>" class="jr-readlink">Read article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </article>
        <?php endif; ?>

        <?php if (!empty($rest)): ?>
        <div class="jr-grid">
            <?php foreach ($rest as $p):
                $imgSrc = $p['featured_image'] ?: $p['featured_thumb'] ?: 'assets/images/resource/news-10.jpg';
                $link   = $base_url . 'blog/' . rawurlencode($p['slug']);
                $excerpt = $p['excerpt'] ?: excerpt_of($p['content'], 200);
                $rMin = $renderMeta($p);
                ?>
                <article class="jr-card">
                    <a href="<?= e($link) ?>" class="jr-card__media" aria-label="<?= e($p['title']) ?>">
                        <img src="<?= e(asset_url($imgSrc)) ?>" alt="<?= e($p['title']) ?>" width="370" height="232" loading="lazy">
                        <?php if (!empty($p['category'])): ?>
                            <span class="jr-card__cat"><?= e(ucfirst($p['category'])) ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="jr-card__body">
                        <ul class="jr-card__meta">
                            <?php if (!empty($p['post_date'])): ?>
                                <li><i class="fa-solid fa-calendar"></i><?= e(pretty_date($p['post_date'])) ?></li>
                            <?php endif; ?>
                            <li><i class="fa-solid fa-clock"></i><?= (int)$rMin ?> min</li>
                        </ul>
                        <h2 class="jr-card__title"><a href="<?= e($link) ?>"><?= e($p['title']) ?></a></h2>
                        <p class="jr-card__excerpt"><?= e($excerpt) ?></p>
                        <a href="<?= e($link) ?>" class="jr-readlink">Read article <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    <?php endif; ?>

    <?php if ($pages > 1): ?>
        <ul class="jr-pager">
            <?php if ($pageNum > 1): ?>
                <li><a href="<?= e($__buildUrl(['pg' => $pageNum - 1])) ?>" aria-label="Previous"><i class="fa-solid fa-angle-left"></i></a></li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li>
                    <?php if ($i === $pageNum): ?>
                        <span class="is-active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="<?= e($__buildUrl(['pg' => $i])) ?>"><?= $i ?></a>
                    <?php endif; ?>
                </li>
            <?php endfor; ?>
            <?php if ($pageNum < $pages): ?>
                <li><a class="jr-next" href="<?= e($__buildUrl(['pg' => $pageNum + 1])) ?>" aria-label="Next">Next <i class="fa-solid fa-arrow-right"></i></a></li>
            <?php endif; ?>
        </ul>
    <?php endif; ?>

</div>
