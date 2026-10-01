<?php
$__pp        = site_page('privacy');
$__ppTitle   = $__pp['title']      ?? 'Privacy Policy';
$__ppBody    = $__pp['body']
    ?? '<p>This Privacy Policy explains how Southlake Floors TX collects, uses, and protects the information you share with us through this website.</p>';
$__ppUpdated = !empty($__pp['updated_at']) ? pretty_date($__pp['updated_at'], 'F j, Y') : '';

$seo = [
    'title'       => $__ppTitle . ' | Southlake Floors TX',
    'description' => 'Privacy policy for Southlake Floors TX — how we collect, use, and protect your information.',
    'canonical'   => rtrim($base_url ?? '/', '/') . '/privacy',
    'breadcrumbs' => [
        ['name' => 'Home',      'url' => ''],
        ['name' => $__ppTitle,  'url' => 'privacy'],
    ],
];
?>

<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h2><?= e($__ppTitle) ?></h2>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li><?= e($__ppTitle) ?></li>
        </ul>
    </div>
</section>

<section class="legal-page">
    <div class="auto-container">
        <article class="legal-card">
            <header class="legal-card__head">
                <span class="legal-card__eyebrow"><i class="fa-solid fa-shield-halved"></i> Legal &middot; Privacy</span>
                <h1 class="legal-card__title"><?= e($__ppTitle) ?></h1>
                <?php if ($__ppUpdated): ?>
                    <div class="legal-card__meta">Last updated <strong><?= e($__ppUpdated) ?></strong></div>
                <?php endif; ?>
            </header>
            <div class="legal-card__body">
                <?= $__ppBody ?>
            </div>
            <footer class="legal-card__foot">
                <div class="legal-card__foot-text">Questions about this policy? We're here to help.</div>
                <div class="legal-card__foot-actions">
                    <a class="theme-btn btn-style-one" href="<?= e($base_url) ?>contact"><span>Contact Us</span></a>
                    <a class="theme-btn btn-style-three" href="<?= e($base_url) ?>terms"><span>View Terms</span></a>
                </div>
            </footer>
        </article>
    </div>
</section>
