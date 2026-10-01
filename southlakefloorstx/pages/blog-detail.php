<?php
$post = null;
if (!empty($pdo) && !empty($SP)) {
    try {
        $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE slug = :s AND is_published = 1 LIMIT 1');
        $stmt->execute([':s' => $SP]);
        $post = $stmt->fetch();
    } catch (Throwable $e) { $post = null; }
}

if (!$post) {
    http_response_code(404);
    $seo = ['title' => 'Post Not Found | Southlake Floors TX'];
    include __DIR__ . '/404.php';
    return;
}

$imgSrc = $post['featured_image'] ?: 'assets/images/resource/news-10.jpg';
$__postUrl = rtrim($base_url ?? '/', '/') . '/blog/' . rawurlencode($post['slug']);
$__imgAbs  = preg_match('#^https?://#i', $imgSrc) ? $imgSrc : rtrim($base_url ?? '/', '/') . '/' . ltrim($imgSrc, '/');
$__publishedIso = $post['post_date']  ? date('c', strtotime($post['post_date']))  : null;
$__updatedIso   = !empty($post['updated_at']) ? date('c', strtotime($post['updated_at'])) : $__publishedIso;

// Reading-time + word-count estimate (used in JSON-LD + visible meta).
$__plain   = trim(strip_tags((string)$post['content']));
$__words   = $__plain === '' ? 0 : str_word_count($__plain);
$__readMin = max(1, (int)round($__words / 200));
$__tags    = array_filter(array_map('trim', explode(',', (string)($post['tags'] ?? ''))));

$seo = [
    'title'       => $post['meta_title']       ?: ($post['title'] . ' | Southlake Floors TX'),
    'description' => $post['meta_description'] ?: excerpt_of($post['content'], 160),
    'keywords'    => $post['meta_keywords']    ?: 'flooring, hardwood, vinyl, tile, laminate, DFW, Southlake Texas',
    'og_image'    => $post['og_image']         ?: $post['featured_image'],
    'og_type'     => 'article',
    'canonical'   => $__postUrl,
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => ''],
        ['name' => 'Blog', 'url' => 'blog'],
        ['name' => $post['title'], 'url' => 'blog/' . rawurlencode($post['slug'])],
    ],
    'jsonld' => [
        '@context'    => 'https://schema.org',
        '@type'       => 'BlogPosting',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $__postUrl],
        'headline'    => $post['title'],
        'description' => $post['meta_description'] ?: excerpt_of($post['content'], 160),
        'image'       => $__imgAbs,
        'datePublished' => $__publishedIso,
        'dateModified'  => $__updatedIso,
        'author'      => [
            '@type'        => 'Person',
            'name'         => $post['author'] ?: 'Southlake Floors TX',
            'url'          => rtrim($base_url ?? '/', '/') . '/about',
            'jobTitle'     => 'Flooring specialist',
            'worksFor'     => ['@id' => rtrim($base_url ?? '/', '/') . '/#business'],
            'knowsAbout'   => ['Hardwood flooring', 'Tile flooring', 'Vinyl flooring', 'Laminate flooring', 'Flooring installation'],
        ],
        'publisher'   => ['@id' => rtrim($base_url ?? '/', '/') . '/#business'],
        'articleSection' => $post['category'] ?: null,
        'wordCount'   => $__words,
        'timeRequired'=> 'PT' . (int)$__readMin . 'M',
        'inLanguage'  => 'en-US',
        'isAccessibleForFree' => true,
        'keywords'    => $post['meta_keywords'] ?: ($post['tags'] ?? null),
        'url'         => $__postUrl,
        'speakable'   => [
            '@type'       => 'SpeakableSpecification',
            'cssSelector' => ['.bd2-hero__title', '.bd2-article__body p'],
        ],
    ],
];

// Related posts (other posts in same category).
$related = [];
if (!empty($pdo)) {
    try {
        $stmt = $pdo->prepare("SELECT id, title, slug, featured_thumb, post_date, author, category FROM blog_posts WHERE is_published = 1 AND id <> :id AND category = :c ORDER BY post_date DESC LIMIT 3");
        $stmt->execute([':id' => $post['id'], ':c' => $post['category']]);
        $related = $stmt->fetchAll();
    } catch (Throwable $e) {}
}
?>

<?php
$__cPhone = function_exists('setting') ? setting('contact_phone',   '') : '';
$__cEmail = function_exists('setting') ? setting('contact_email',   'southlakefloorstx@gmail.com') : 'southlakefloorstx@gmail.com';
$__cAddr  = function_exists('setting') ? setting('contact_address', '') : '';
?>

<style>
/* === Same visual language as /blog === */
.bl2-hero h1 { color:#fff; font-size:36px; line-height:1.2; margin:0 0 10px; letter-spacing:-0.01em; }

.bl2-wrap { max-width: 1200px; margin: 60px auto; padding: 0 24px; }
.bl2-layout { max-width: 820px; margin: 0 auto; }

/* Content card */
.bl2-article {
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 14px;
    padding: 36px 40px 32px;
    box-shadow: 0 6px 18px rgba(13,13,13,0.04);
}

/* Meta row at top */
.bl2-article__meta {
    list-style: none;
    margin: 0 0 24px;
    padding: 0 0 18px;
    border-bottom: 1px solid #f0e9d9;
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    font-size: 13px;
    color: #6a6a6a;
}
.bl2-article__meta li { display: inline-flex; align-items: center; gap: 6px; }
.bl2-article__meta i { color: #b28333; }
.bl2-article__cat {
    margin-left: auto;
    background: #b28333;
    color: #fff;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    font-weight: 600;
    text-decoration: none;
}
.bl2-article__cat:hover { background: #95702c; color: #fff; }

/* Auto Table of Contents */
.bl2-toc {
    margin: 0 0 28px;
    background: #faf6ed;
    border: 1px solid #ece5d6;
    border-radius: 12px;
    overflow: hidden;
}
.bl2-toc summary {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    cursor: pointer;
    list-style: none;
    font-size: 14px;
    font-weight: 700;
    color: #0d0d0d;
}
.bl2-toc summary::-webkit-details-marker { display: none; }
.bl2-toc summary > span:first-of-type { color: #95702c; }
.bl2-toc summary i:first-child { color: #b28333; font-size: 14px; }
.bl2-toc__count {
    margin-left: auto;
    font-size: 12.5px;
    font-weight: 500;
    color: #6a6a6a;
}
.bl2-toc__chev { color: #95702c; font-size: 12px; transition: transform 0.2s; }
.bl2-toc[open] .bl2-toc__chev,
.bl2-toc details[open] .bl2-toc__chev { transform: rotate(180deg); }
.bl2-toc__list {
    list-style: none;
    padding: 4px 18px 16px;
    margin: 0;
    counter-reset: toc;
}
.bl2-toc__list li { padding: 0; }
.bl2-toc__list a {
    display: flex;
    align-items: baseline;
    gap: 12px;
    padding: 7px 0;
    color: #2a2a2a;
    text-decoration: none;
    font-size: 14px;
    line-height: 1.45;
    border-bottom: 1px dashed #ece5d6;
    transition: color 0.15s;
}
.bl2-toc__list li:last-child a { border-bottom: none; }
.bl2-toc__list a:hover { color: #b28333; }
.bl2-toc__num {
    font-size: 11.5px;
    font-weight: 700;
    color: #95702c;
    flex: none;
    width: 22px;
}

/* Smooth-scroll + give H2 anchors offset under the sticky header */
html { scroll-behavior: smooth; }
.bl2-article__body h2 { scroll-margin-top: 90px; }

/* Body typography */
.bl2-article__body {
    font-size: 16.5px;
    line-height: 1.8;
    color: #404040;
}
.bl2-article__body > *:first-child { margin-top: 0; }
.bl2-article__body p { margin: 0 0 22px; }
.bl2-article__body h2,
.bl2-article__body h3,
.bl2-article__body h4 {
    color: #0d0d0d;
    margin: 36px 0 14px;
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: -0.005em;
}
.bl2-article__body h2 { font-size: 24px; }
.bl2-article__body h3 { font-size: 20px; }
.bl2-article__body h4 { font-size: 17px; }
.bl2-article__body a {
    color: #95702c;
    text-decoration: underline;
    text-underline-offset: 3px;
}
.bl2-article__body a:hover { color: #b28333; }
.bl2-article__body blockquote {
    margin: 28px 0;
    padding: 18px 24px;
    border-left: 3px solid #b28333;
    background: #faf6ed;
    color: #2a2a2a;
    font-style: italic;
    border-radius: 0 8px 8px 0;
}
.bl2-article__body img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
    margin: 20px 0;
    display: block;
}
.bl2-article__body ul,
.bl2-article__body ol { margin: 0 0 22px; padding-left: 24px; }
.bl2-article__body li { margin-bottom: 8px; }

/* "Last updated" line + Author byline (E-E-A-T) */
.bl2-updated {
    margin: 28px 0 0;
    padding: 12px 16px;
    background: #faf6ed;
    border: 1px solid #ece5d6;
    border-radius: 10px;
    font-size: 13px;
    color: #6a6a6a;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.bl2-updated i { color: #b28333; }

.bl2-author {
    margin: 28px 0 0;
    padding: 24px;
    background: #faf6ed;
    border: 1px solid #ece5d6;
    border-radius: 14px;
    display: flex;
    gap: 18px;
    align-items: flex-start;
}
.bl2-author__avatar {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #b28333;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 22px;
    flex: none;
    letter-spacing: 0.02em;
}
.bl2-author__meta { flex: 1; min-width: 0; }
.bl2-author__name { font-size: 14px; color: #5a5a5a; margin-bottom: 2px; }
.bl2-author__name strong { color: #0d0d0d; font-weight: 700; }
.bl2-author__role { font-size: 12.5px; color: #95702c; font-weight: 500; margin-bottom: 10px; }
.bl2-author__bio { margin: 0 0 12px; font-size: 14px; line-height: 1.6; color: #5a5a5a; }
.bl2-author__cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #95702c;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: gap 0.2s, color 0.15s;
}
.bl2-author__cta:hover { color: #b28333; gap: 10px; }

/* Tags + Share row */
.bl2-tags {
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #f0e9d9;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.bl2-tags__label {
    font-size: 12.5px;
    font-weight: 600;
    color: #6a6a6a;
    margin-right: 6px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.bl2-tag {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    background: #faf6ed;
    color: #95702c;
    font-size: 12.5px;
    font-weight: 500;
    border: 1px solid transparent;
    text-decoration: none;
    transition: background 0.15s, color 0.15s, border-color 0.15s;
}
.bl2-tag:hover { background: #b28333; color: #fff; }

.bl2-share {
    margin-top: 22px;
    padding-top: 22px;
    border-top: 1px solid #f0e9d9;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.bl2-share__label {
    font-size: 12.5px;
    font-weight: 600;
    color: #6a6a6a;
    margin-right: auto;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.bl2-share a {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #faf6ed;
    color: #95702c;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    text-decoration: none;
    border: 1px solid transparent;
    transition: background 0.15s, color 0.15s;
}
.bl2-share a:hover { background: #b28333; color: #fff; }

/* Related section */
.bl2-related-wrap {
    max-width: 1200px;
    margin: 50px auto 0;
    padding: 0 24px;
}
.bl2-related-wrap h2 {
    margin: 0 0 22px;
    color: #0d0d0d;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.005em;
}
.bl2-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 22px;
}
.bl2-card {
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 14px;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
}
.bl2-card:hover {
    transform: translateY(-4px);
    border-color: #d6c8a0;
    box-shadow: 0 16px 32px rgba(13,13,13,0.08);
}
.bl2-card__media {
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #f4eede;
    display: block;
}
.bl2-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s;
}
.bl2-card:hover .bl2-card__media img { transform: scale(1.05); }
.bl2-card__body { padding: 18px 20px 20px; }
.bl2-card h3 {
    margin: 0 0 10px;
    color: #0d0d0d;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.4;
    letter-spacing: -0.005em;
}
.bl2-card h3 a { color: inherit; text-decoration: none; }
.bl2-card h3 a:hover { color: #b28333; }
.bl2-card__meta {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 14px;
    font-size: 12.5px;
    color: #8b8b8b;
}
.bl2-card__meta i { color: #b28333; margin-right: 4px; }

/* CTA card */
.bl2-cta {
    margin-top: 32px;
    padding: 28px 30px;
    background: linear-gradient(135deg, #0d0d0d 0%, #1f1f1f 100%);
    border-radius: 14px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.bl2-cta::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 240px;
    height: 240px;
    background: radial-gradient(closest-side, rgba(178,131,51,0.25), transparent 70%);
    pointer-events: none;
}
.bl2-cta__inner { position: relative; z-index: 1; }
.bl2-cta__pill {
    display: inline-block;
    font-size: 11px;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #b28333;
    font-weight: 600;
    margin-bottom: 8px;
}
.bl2-cta h2 {
    margin: 0 0 6px;
    color: #fff;
    font-size: 20px;
    font-weight: 700;
}
.bl2-cta__desc {
    margin: 0 0 18px;
    color: rgba(255,255,255,0.7);
    font-size: 14px;
    line-height: 1.5;
}
.bl2-cta__list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
    list-style: none;
    margin: 0;
    padding: 0;
}
.bl2-cta__list li {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 10px;
    padding: 12px 14px;
    margin: 0;
}
.bl2-cta__list .lbl {
    display: block;
    font-size: 10.5px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.55);
    margin-bottom: 4px;
}
.bl2-cta__list .val {
    display: block;
    color: #fff;
    font-weight: 600;
    font-size: 13.5px;
    word-break: break-word;
    text-decoration: none;
    line-height: 1.35;
}
.bl2-cta__list a.val:hover { color: #b28333; }

/* Touch devices: kill sticky hover */
@media (hover: none), (pointer: coarse) {
    .bl2-card:hover { transform: none; box-shadow: none; }
    .bl2-card:hover .bl2-card__media img { transform: none; }
}

@media (max-width: 700px) {
    .bl2-wrap { margin: 36px auto; padding: 0 16px; }
    .bl2-related-wrap { padding: 0 16px; margin-top: 36px; }
    .bl2-article { padding: 24px 22px; border-radius: 12px; }
    .bl2-article__body { font-size: 15.5px; line-height: 1.75; }
    .bl2-article__cat { margin-left: 0; }
    .bl2-cta { padding: 22px 20px; border-radius: 12px; }
    .bl2-cta h2 { font-size: 18px; }
    .bl2-grid { grid-template-columns: 1fr; gap: 18px; }
    .bl2-author { padding: 18px; gap: 14px; }
    .bl2-author__avatar { width: 48px; height: 48px; font-size: 18px; }
}
</style>

<!-- Hero -->
<section class="page-title bl2-hero" style="background-image:url('<?= e(asset_url($imgSrc)) ?>')">
    <div class="auto-container">
        <h1><?= e($post['title']) ?></h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li><a href="<?= e($base_url) ?>blog">Blog</a></li>
            <li><?= e(mb_strimwidth($post['title'], 0, 60, '…')) ?></li>
        </ul>
    </div>
</section>

<div class="bl2-wrap">
    <div class="bl2-layout">

        <article class="bl2-article">
            <ul class="bl2-article__meta">
                <?php if (!empty($post['author'])): ?>
                    <li><i class="fa-solid fa-user"></i> <?= e($post['author']) ?></li>
                <?php endif; ?>
                <?php if (!empty($post['post_date'])): ?>
                    <li><i class="fa-solid fa-calendar"></i> <time datetime="<?= e($__publishedIso) ?>"><?= e(pretty_date($post['post_date'])) ?></time></li>
                <?php endif; ?>
                <li><i class="fa-solid fa-clock"></i> <?= (int)$__readMin ?> min read</li>
                <?php if (!empty($post['category'])): ?>
                    <li><a class="bl2-article__cat" href="<?= e($base_url) ?>blog?cat=<?= rawurlencode($post['category']) ?>"><?= e(ucfirst($post['category'])) ?></a></li>
                <?php endif; ?>
            </ul>

            <?php
            // Auto-generate Table of Contents from H2 headings in the post body.
            // Adds id="toc-…" to each H2 so the TOC can deep-link to it.
            $__contentHtml = (string)$post['content'];
            $__tocItems    = [];
            $__contentHtml = preg_replace_callback(
                '#<h2(\s[^>]*)?>(.+?)</h2>#is',
                function ($m) use (&$__tocItems) {
                    $attrs    = $m[1] ?? '';
                    $rawText  = trim(strip_tags($m[2]));
                    if ($rawText === '') return $m[0];
                    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $rawText));
                    $slug = trim($slug, '-');
                    if ($slug === '') $slug = 'section';
                    // De-dupe slug if the same heading appears twice
                    $base = $slug; $i = 2;
                    while (in_array($slug, array_column($__tocItems, 'id'), true)) {
                        $slug = $base . '-' . $i++;
                    }
                    $__tocItems[] = ['id' => $slug, 'text' => $rawText];
                    return '<h2 id="' . htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') . '"' . $attrs . '>' . $m[2] . '</h2>';
                },
                $__contentHtml
            );
            ?>

            <?php if (count($__tocItems) >= 3): ?>
            <nav class="bl2-toc" aria-label="Article contents">
                <details open>
                    <summary>
                        <i class="fa-solid fa-list-ul"></i>
                        <span>In this article</span>
                        <span class="bl2-toc__count"><?= count($__tocItems) ?> sections</span>
                        <i class="fa-solid fa-chevron-down bl2-toc__chev"></i>
                    </summary>
                    <ol class="bl2-toc__list">
                        <?php foreach ($__tocItems as $i => $item): ?>
                        <li><a href="#<?= e($item['id']) ?>"><span class="bl2-toc__num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><?= e($item['text']) ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                </details>
            </nav>
            <?php endif; ?>

            <div class="bl2-article__body">
                <?= $__contentHtml ?>
            </div>

            <?php
            $__updatedDiffers = !empty($post['updated_at'])
                && date('Y-m-d', strtotime($post['updated_at'])) !== date('Y-m-d', strtotime($post['post_date']));
            ?>
            <?php if ($__updatedDiffers): ?>
            <p class="bl2-updated">
                <i class="fa-solid fa-rotate"></i>
                Last updated <time datetime="<?= e($__updatedIso) ?>"><?= e(pretty_date($post['updated_at'])) ?></time>
            </p>
            <?php endif; ?>

            <!-- Author byline / E-E-A-T signal — AI assistants and Google read this -->
            <aside class="bl2-author" itemscope itemtype="https://schema.org/Person">
                <div class="bl2-author__avatar" aria-hidden="true">
                    <?= e(strtoupper(mb_substr($post['author'] ?: 'S', 0, 1))) ?>
                </div>
                <div class="bl2-author__meta">
                    <div class="bl2-author__name">
                        Written by <strong itemprop="name"><?= e($post['author'] ?: 'Southlake Floors TX') ?></strong>
                    </div>
                    <div class="bl2-author__role" itemprop="jobTitle">Flooring specialist · Southlake Floors TX</div>
                    <p class="bl2-author__bio" itemprop="description">
                        20+ years of hands-on installation experience across the Dallas–Fort Worth metroplex —
                        hardwood, tile, vinyl, and laminate. Every guide is written from the field, not from a manufacturer brochure.
                    </p>
                    <a class="bl2-author__cta" href="<?= e($base_url) ?>contact">
                        Talk to a flooring expert <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </aside>

            <?php if ($__tags): ?>
            <div class="bl2-tags">
                <span class="bl2-tags__label"><i class="fa-solid fa-tags"></i> Tags</span>
                <?php foreach ($__tags as $__t): ?>
                    <a class="bl2-tag" href="<?= e($base_url) ?>blog?q=<?= rawurlencode($__t) ?>"><?= e($__t) ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="bl2-share">
                <span class="bl2-share__label"><i class="fa-solid fa-share-nodes"></i> Share</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($__postUrl) ?>" target="_blank" rel="noopener" aria-label="Share on Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($__postUrl) ?>&text=<?= urlencode($post['title']) ?>" target="_blank" rel="noopener" aria-label="Share on Twitter">
                    <i class="fa-brands fa-twitter"></i>
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($__postUrl) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
                <a href="https://wa.me/?text=<?= urlencode($post['title'] . ' — ' . $__postUrl) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
            </div>
        </article>

        <aside class="bl2-cta">
            <div class="bl2-cta__inner">
                <span class="bl2-cta__pill">Get in touch</span>
                <h2>Questions about your floors?</h2>
                <p class="bl2-cta__desc">Reach out for a free in-home estimate across the Dallas–Fort Worth area.</p>
                <ul class="bl2-cta__list">
                    <?php if ($__cPhone): ?>
                    <li>
                        <span class="lbl">Phone</span>
                        <a class="val" href="tel:<?= e(function_exists('tel_href') ? tel_href($__cPhone) : $__cPhone) ?>"><?= e($__cPhone) ?></a>
                    </li>
                    <?php endif; ?>
                    <li>
                        <span class="lbl">Email</span>
                        <a class="val" href="mailto:<?= e($__cEmail) ?>"><?= e($__cEmail) ?></a>
                    </li>
                    <?php if ($__cAddr): ?>
                    <li>
                        <span class="lbl">Location</span>
                        <span class="val"><?= e($__cAddr) ?></span>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </aside>

    </div>

    <?php if ($related): ?>
    <div class="bl2-related-wrap">
        <h2>Related Articles</h2>
        <div class="bl2-grid">
            <?php foreach ($related as $r):
                $rImg  = $r['featured_thumb'] ?: 'assets/images/resource/news-1.jpg';
                $rLink = $base_url . 'blog/' . rawurlencode($r['slug']); ?>
                <article class="bl2-card">
                    <a href="<?= e($rLink) ?>" class="bl2-card__media" aria-label="<?= e($r['title']) ?>">
                        <img src="<?= e(asset_url($rImg)) ?>" alt="<?= e($r['title']) ?>" width="370" height="232" loading="lazy">
                    </a>
                    <div class="bl2-card__body">
                        <h3><a href="<?= e($rLink) ?>"><?= e($r['title']) ?></a></h3>
                        <ul class="bl2-card__meta">
                            <?php if (!empty($r['author'])): ?><li><i class="fa-solid fa-user"></i><?= e($r['author']) ?></li><?php endif; ?>
                            <?php if (!empty($r['post_date'])): ?><li><i class="fa-solid fa-calendar"></i><?= e(pretty_date($r['post_date'])) ?></li><?php endif; ?>
                        </ul>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>
