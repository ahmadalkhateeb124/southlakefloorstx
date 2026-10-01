<?php
$__tp        = site_page('terms');
$__tpTitle   = $__tp['title']      ?? 'Terms of Service';
$__tpBody    = $__tp['body']
    ?? '<p>By accessing and using the Southlake Floors TX website, you agree to the following terms.</p>';
$__tpUpdated = !empty($__tp['updated_at']) ? pretty_date($__tp['updated_at'], 'F j, Y') : '';

$seo = [
    'title'       => $__tpTitle . ' | Southlake Floors TX',
    'description' => 'Terms of service for Southlake Floors TX — the rules for using this website.',
    'canonical'   => rtrim($base_url ?? '/', '/') . '/terms',
    'breadcrumbs' => [
        ['name' => 'Home',      'url' => ''],
        ['name' => $__tpTitle,  'url' => 'terms'],
    ],
];
?>

<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h2><?= e($__tpTitle) ?></h2>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li><?= e($__tpTitle) ?></li>
        </ul>
    </div>
</section>

<section class="legal-page">
    <div class="auto-container">
        <article class="legal-card">
            <header class="legal-card__head">
                <span class="legal-card__eyebrow"><i class="fa-solid fa-scale-balanced"></i> Legal &middot; Terms</span>
                <h1 class="legal-card__title"><?= e($__tpTitle) ?></h1>
                <?php if ($__tpUpdated): ?>
                    <div class="legal-card__meta">Last updated <strong><?= e($__tpUpdated) ?></strong></div>
                <?php endif; ?>
            </header>
            <div class="legal-card__body">
                <?= $__tpBody ?>
            </div>
            <footer class="legal-card__foot">
                <div class="legal-card__foot-text">Questions about these terms? We're here to help.</div>
                <div class="legal-card__foot-actions">
                    <a class="theme-btn btn-style-one  " href="<?= e($base_url) ?>contact"><span>Contact Us</span></a>
                    <a class="theme-btn btn-style-three" href="<?= e($base_url) ?>privacy"><span>View Privacy</span></a>
                </div>
            </footer>
        </article>
    </div>
</section>
