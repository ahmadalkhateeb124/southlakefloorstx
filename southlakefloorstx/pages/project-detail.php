<?php
$project = null;
$gallery = [];

if (!empty($pdo) && !empty($SP)) {
    try {
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE slug = :s AND is_published = 1 LIMIT 1');
        $stmt->execute([':s' => $SP]);
        $project = $stmt->fetch();
        if ($project) {
            $g = $pdo->prepare('SELECT * FROM project_images WHERE project_id = :id ORDER BY sort_order, id');
            $g->execute([':id' => $project['id']]);
            $gallery = $g->fetchAll();
        }
    } catch (Throwable $e) { $project = null; }
}

if (!$project) {
    http_response_code(404);
    $seo = ['title' => 'Project Not Found | Southlake Floors TX'];
    include __DIR__ . '/404.php';
    return;
}

$cover = $project['cover_image'] ?: 'assets/images/gallery/21.jpg';
$__projUrl  = rtrim($base_url ?? '/', '/') . '/projectsgallery/' . rawurlencode($project['slug']);
$__coverAbs = preg_match('#^https?://#i', $cover) ? $cover : rtrim($base_url ?? '/', '/') . '/' . ltrim($cover, '/');
$__projDesc = $project['meta_description'] ?: excerpt_of($project['description'], 160);

$__galleryImgs = [$__coverAbs];
foreach ($gallery as $gi) {
    $p = $gi['image_path'] ?? '';
    if (!$p) continue;
    $__galleryImgs[] = preg_match('#^https?://#i', $p) ? $p : rtrim($base_url ?? '/', '/') . '/' . ltrim($p, '/');
}

$seo = [
    'title'       => $project['meta_title']       ?: ($project['title'] . ' | Southlake Floors TX'),
    'description' => $__projDesc,
    'keywords'    => $project['meta_keywords']    ?: ($project['category'] . ', ' . $project['location']),
    'og_image'    => $project['og_image']         ?: $project['cover_image'],
    'og_type'     => 'article',
    'canonical'   => $__projUrl,
    'breadcrumbs' => [
        ['name' => 'Home',    'url' => ''],
        ['name' => 'Gallery', 'url' => 'projectsgallery'],
        ['name' => $project['title'], 'url' => 'projectsgallery/' . rawurlencode($project['slug'])],
    ],
    'jsonld' => [
        '@context'    => 'https://schema.org',
        '@type'       => 'CreativeWork',
        'name'        => $project['title'],
        'headline'    => $project['title'],
        'description' => $__projDesc,
        'image'       => $__galleryImgs,
        'url'         => $__projUrl,
        'creator'     => ['@id' => rtrim($base_url ?? '/', '/') . '/#business'],
        'dateCreated' => $project['project_date'] ? date('c', strtotime($project['project_date'])) : null,
        'locationCreated' => $project['location'] ? ['@type' => 'Place', 'name' => $project['location']] : null,
        'about'       => $project['category'] ?: null,
    ],
];
?>

<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1><?= e($project['title']) ?></h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li><a href="projectsgallery">Gallery</a></li>
            <li><?= e(mb_strimwidth($project['title'], 0, 60, '…')) ?></li>
        </ul>
    </div>
</section>
<!-- End Page Title -->

<style>
.project-detail__cover { position: relative; width: 100%; aspect-ratio: 16 / 9; overflow: hidden; border-radius: 8px; background: #f5ebde; }
.project-detail__cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; }
.project-detail__desc { margin-top: 30px; line-height: 1.8; color: #3a2d21; }
.project-detail__gallery-title { margin: 40px 0 20px; font-weight: 600; }
.project-gallery-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
@media (max-width: 560px) { .project-gallery-grid { grid-template-columns: 1fr; } }
.project-gallery-card { position: relative; width: 100%; aspect-ratio: 4 / 3; overflow: hidden; border-radius: 8px; background: #f5ebde; border: 1px solid #efe4d6; transition: box-shadow .3s ease, transform .3s ease; }
.project-gallery-card:hover { box-shadow: 0 12px 28px rgba(28, 13, 0, .12); transform: translateY(-3px); }
.project-gallery-card > a { display: block; position: absolute; inset: 0; }
.project-gallery-card img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s ease; }
.project-gallery-card:hover img { transform: scale(1.06); }
.project-gallery-card__search { position: absolute; top: 12px; right: 12px; width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; color: #fff; background: rgba(28, 13, 0, .55); font-size: 14px; opacity: 0; transition: opacity .3s ease, background .2s ease; text-decoration: none; font-family: "flaticon_fllopi-icons"; z-index: 2; }
.project-gallery-card__search:hover { background: var(--main-color, #b28333); color: #fff; }
.project-gallery-card:hover .project-gallery-card__search { opacity: 1; }
.project-sidebar { background: #fbefe2; padding: 30px; border-radius: 8px; border: 1px solid #efe4d6; }
.project-sidebar__title { font-size: 18px; font-weight: 600; margin: 0 0 16px; color: #1c0d00; }
.project-sidebar dt { font-size: 11.5px; text-transform: uppercase; letter-spacing: 1.2px; color: #7a736c; margin-top: 14px; }
.project-sidebar dt:first-of-type { margin-top: 0; }
.project-sidebar dd { margin: 4px 0 0; font-weight: 600; color: #1c0d00; }
</style>
<section class="gallery-one">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-8 col-md-12 col-sm-12">
                <?php if (!empty($project['before_image']) && !empty($project['after_image'])): ?>
                <!-- Before / After interactive slider — drag to compare -->
                <figure class="ba-slider" aria-label="Before and after slider">
                    <div class="ba-slider__row">
                        <span class="ba-slider__chip ba-slider__chip--before">Before</span>
                        <span class="ba-slider__chip ba-slider__chip--after">After</span>
                    </div>
                    <div class="ba-slider__stage" tabindex="0" role="slider" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50" aria-label="Before/after comparison — drag to reveal">
                        <img class="ba-slider__after"  src="<?= e(asset_url($project['after_image'])) ?>"  alt="After: <?= e($project['title']) ?>" loading="lazy">
                        <div class="ba-slider__beforeWrap">
                            <img class="ba-slider__before" src="<?= e(asset_url($project['before_image'])) ?>" alt="Before: <?= e($project['title']) ?>" loading="lazy">
                        </div>
                        <div class="ba-slider__handle" aria-hidden="true">
                            <i class="fa-solid fa-arrows-left-right"></i>
                        </div>
                    </div>
                    <figcaption class="ba-slider__hint">Drag the handle (or arrow keys) to compare</figcaption>
                </figure>
                <?php else: ?>
                <div class="project-detail__cover">
                    <img src="<?= e(asset_url($cover)) ?>" alt="<?= e($project['title']) ?>">
                </div>
                <?php endif; ?>

                <?php if ($project['description']): ?>
                    <div class="project-detail__desc">
                        <?= nl2br(e($project['description'])) ?>
                    </div>
                <?php endif; ?>

                <?php if ($gallery): ?>
                    <h3 class="project-detail__gallery-title">Project Gallery</h3>
                    <div class="project-gallery-grid">
                        <?php foreach ($gallery as $img):
                            $src   = $img['image_path'];
                            $thumb = $img['thumb_path'] ?: $src; ?>
                            <div class="project-gallery-card">
                                <a class="lightbox-image" href="<?= e(asset_url($src)) ?>" title="<?= e($project['title']) ?>">
                                    <img src="<?= e(asset_url($thumb)) ?>" alt="<?= e($project['title']) ?>" loading="lazy">
                                </a>
                                <a class="project-gallery-card__search lightbox-image flaticon-search-interface-symbol" href="<?= e(asset_url($src)) ?>" aria-label="View image"></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4 col-md-12 col-sm-12">
                <aside class="sidebar">
                    <div class="project-sidebar">
                        <h5 class="project-sidebar__title">Project Details</h5>
                        <dl style="margin:0">
                            <?php if ($project['category']): ?>
                                <dt>Category</dt>
                                <dd><?= e(ucfirst($project['category'])) ?></dd>
                            <?php endif; ?>
                            <?php if ($project['location']): ?>
                                <dt>Location</dt>
                                <dd><?= e($project['location']) ?></dd>
                            <?php endif; ?>
                            <?php if ($project['project_date']): ?>
                                <dt>Completed</dt>
                                <dd><?= e(pretty_date($project['project_date'])) ?></dd>
                            <?php endif; ?>
                        </dl>
                        <div style="margin-top:22px">
                            <a href="contact" class="theme-btn btn-style-one" style="width:100%;text-align:center">
                                <span class="btn-wrap">
                                    <span class="text-one">Request Similar</span>
                                    <span class="text-two">Request Similar</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<style>
/* Before/After slider */
.ba-slider { margin: 0 0 24px; padding: 0; }
.ba-slider__row { display: flex; justify-content: space-between; margin-bottom: 10px; }
.ba-slider__chip { font-size: 11px; letter-spacing: 0.16em; text-transform: uppercase; font-weight: 700; padding: 5px 12px; border-radius: 999px; }
.ba-slider__chip--before { background: #ece5d6; color: #6a6a6a; }
.ba-slider__chip--after  { background: #b28333; color: #fff; }
.ba-slider__stage {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    border-radius: 12px;
    background: #1a1a1a;
    user-select: none;
    cursor: ew-resize;
    border: 1px solid #ece5d6;
}
.ba-slider__stage:focus-visible { outline: 3px solid rgba(178,131,51,0.5); outline-offset: 2px; }
.ba-slider__after { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; }
.ba-slider__beforeWrap {
    position: absolute; inset: 0;
    width: 50%;
    overflow: hidden;
    pointer-events: none;
}
.ba-slider__before {
    position: absolute;
    top: 0; left: 0;
    object-fit: cover;
    display: block;
    /* width + height set by JS to match the stage so the wrap clips, not scales */
}
.ba-slider__handle {
    position: absolute;
    top: 0; bottom: 0;
    left: 50%;
    width: 4px;
    background: #fff;
    box-shadow: 0 0 0 1px rgba(0,0,0,0.15), 0 4px 14px rgba(0,0,0,0.25);
    transform: translateX(-50%);
    pointer-events: none;
}
.ba-slider__handle i {
    position: absolute;
    top: 50%; left: 50%;
    width: 44px; height: 44px;
    border-radius: 50%;
    background: #b28333;
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    transform: translate(-50%, -50%);
    box-shadow: 0 6px 18px rgba(13,13,13,0.3);
}
.ba-slider__hint {
    text-align: center;
    margin: 12px 0 0;
    font-size: 12.5px;
    color: #8b8b8b;
}
@media (max-width: 600px) {
    .ba-slider__handle i { width: 38px; height: 38px; font-size: 13px; }
}
</style>

<script>
(function () {
    document.querySelectorAll('.ba-slider__stage').forEach(function (stage) {
        var beforeWrap = stage.querySelector('.ba-slider__beforeWrap');
        var beforeImg  = stage.querySelector('.ba-slider__before');
        var handle     = stage.querySelector('.ba-slider__handle');
        var dragging   = false;

        // Anchor the BEFORE image to stage size so the wrap can clip it without scaling.
        function syncSize() {
            beforeImg.style.width  = stage.clientWidth + 'px';
            beforeImg.style.height = stage.clientHeight + 'px';
        }

        function setPos(pct) {
            pct = Math.max(0, Math.min(100, pct));
            beforeWrap.style.width = pct + '%';
            handle.style.left      = pct + '%';
            stage.setAttribute('aria-valuenow', Math.round(pct));
        }

        function pctFromEvent(e) {
            var rect = stage.getBoundingClientRect();
            var x = (e.touches ? e.touches[0].clientX : e.clientX) - rect.left;
            return (x / rect.width) * 100;
        }

        syncSize();
        window.addEventListener('resize', syncSize);

        stage.addEventListener('mousedown',  function (e) { dragging = true; setPos(pctFromEvent(e)); });
        stage.addEventListener('touchstart', function (e) { dragging = true; setPos(pctFromEvent(e)); }, { passive: true });
        document.addEventListener('mousemove', function (e) { if (dragging) setPos(pctFromEvent(e)); });
        document.addEventListener('touchmove', function (e) { if (dragging) setPos(pctFromEvent(e)); }, { passive: true });
        document.addEventListener('mouseup',   function () { dragging = false; });
        document.addEventListener('touchend',  function () { dragging = false; });

        stage.addEventListener('keydown', function (e) {
            var v = parseFloat(stage.getAttribute('aria-valuenow')) || 50;
            if (e.key === 'ArrowLeft')  { setPos(v - 5); e.preventDefault(); }
            if (e.key === 'ArrowRight') { setPos(v + 5); e.preventDefault(); }
            if (e.key === 'Home')       { setPos(0);    e.preventDefault(); }
            if (e.key === 'End')        { setPos(100);  e.preventDefault(); }
        });

        // Re-sync on image load (in case dimensions weren't ready at first call).
        beforeImg.addEventListener('load', syncSize);

        setPos(50);
    });
})();
</script>
