<?php
ensure_clients_table($pdo);

$clients = [];
try {
    $clients = $pdo->query("SELECT id, name, website_url, logo_path, logo_thumb FROM clients WHERE is_published = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
} catch (Throwable $e) { $clients = []; }

$__site = rtrim($base_url ?? '/', '/');
$seo = [
    'title'       => 'Our Clients & Trusted Partners | Southlake Floors TX',
    'description' => 'We\'re proud to work with builders, designers, and homeowners across the DFW area. Meet some of the trusted partners we\'ve delivered flooring projects for.',
    'keywords'    => 'Southlake Floors clients, flooring partners DFW, trusted flooring contractor, builder partnerships Texas',
    'jsonld' => [
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'CollectionPage',
            '@id'        => $__site . '/clients#webpage',
            'url'        => $__site . '/clients',
            'name'       => 'Clients & Partners — Southlake Floors TX',
            'description'=> 'Builders, designers, and homeowners we\'ve delivered flooring projects for.',
            'isPartOf'   => ['@id' => $__site . '/#website'],
            'about'      => ['@id' => $__site . '/#business'],
            'inLanguage' => 'en-US',
        ],
    ],
];
?>

<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>Trusted DFW Flooring Clients — Builders, Designers &amp; Homeowners</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="index">Home</a></li>
            <li>Clients</li>
        </ul>
    </div>
</section>
<!-- End Page Title -->

<!-- Clients -->
<section class="clients-page">
    <div class="auto-container">

        <div class="sec-title text-center">
            <div class="sec-title_title"><i class="flaticon-wood-1"></i> Trusted by</div>
            <h2 class="sec-title_heading">Builders, Designers & Homeowners Across DFW</h2>
            <div class="sec-title_text">We've had the privilege of partnering with the companies and communities below — delivering hardwood, vinyl, tile, and laminate installations they trust us to get right every time.</div>
        </div>

        <?php if (!$clients): ?>
            <div class="empty-state">
                <div class="empty-state__icon"><i class="flaticon-wood-1"></i></div>
                <h3 class="empty-state__title">Client Showcase Coming Soon</h3>
                <p class="empty-state__text">We're currently preparing our client showcase. In the meantime, browse our project gallery or request a free estimate.</p>
                <div class="empty-state__actions">
                    <a href="projectsgallery" class="theme-btn btn-style-one">
                        <span class="btn-wrap">
                            <span class="text-one">View Projects</span>
                            <span class="text-two">View Projects</span>
                        </span>
                    </a>
                    <?php $__phoneCL = setting('contact_phone', ''); if ($__phoneCL): ?>
                        <a href="tel:<?= e(tel_href($__phoneCL)) ?>" class="empty-state__phone">
                            <i class="flaticon-telephone"></i> <?= e($__phoneCL) ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="clients-grid">
                <?php foreach ($clients as $c):
                    $logo = $c['logo_path'] ?: $c['logo_thumb'];
                    if (!$logo) continue;
                    $hasUrl = !empty($c['website_url']);
                    $tag    = $hasUrl ? 'a' : 'div';
                ?>
                    <<?= $tag ?> class="client-card<?= $hasUrl ? ' client-card--link' : '' ?>"
                        <?php if ($hasUrl): ?>href="<?= e($c['website_url']) ?>" target="_blank" rel="noopener"<?php endif; ?>
                        title="<?= e($c['name']) ?>">
                        <div class="client-card__logo">
                            <img src="<?= e(asset_url($logo)) ?>" alt="<?= e($c['name']) ?> logo" loading="lazy">
                        </div>
                        <div class="client-card__name">
                            <span><?= e($c['name']) ?></span>
                            <?php if ($hasUrl): ?>
                                <i class="fa fa-arrow-up-right-from-square client-card__ext" aria-hidden="true"></i>
                            <?php endif; ?>
                        </div>
                    </<?= $tag ?>>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>
<!-- End Clients -->

<!-- Home Contact -->
<?php
$__phoneCC = setting('contact_phone', '');
$__addrCC  = setting('contact_address', '');
$__emailCC = setting('contact_email', 'southlakefloorstx@gmail.com');
?>
<section class="hc">
    <div class="auto-container">
        <div class="hc__wrap">

            <!-- Info Panel -->
            <div class="hc__info">
                <div class="hc__eyebrow"><i class="flaticon-wood-1"></i> Become a Partner</div>
                <h2 class="hc__title">Let's Work Together</h2>
                <p class="hc__lead">Are you a builder, designer, or property manager looking for a reliable flooring partner in DFW? Tell us about your upcoming projects and we'll get in touch.</p>

                <ul class="hc__items">
                    <?php if ($__phoneCC): ?>
                    <li class="hc__item">
                        <div class="hc__item-ico"><span class="flaticon-telephone"></span></div>
                        <div>
                            <div class="hc__item-label">Call Anytime</div>
                            <div class="hc__item-value"><a href="tel:<?= e(tel_href($__phoneCC)) ?>"><?= e($__phoneCC) ?></a></div>
                        </div>
                    </li>
                    <?php endif; ?>
                    <li class="hc__item">
                        <div class="hc__item-ico"><span class="flaticon-comment"></span></div>
                        <div>
                            <div class="hc__item-label">Email Us</div>
                            <div class="hc__item-value"><a href="mailto:<?= e($__emailCC) ?>"><?= e($__emailCC) ?></a></div>
                        </div>
                    </li>
                    <?php if ($__addrCC): ?>
                    <li class="hc__item">
                        <div class="hc__item-ico"><span class="flaticon-pin"></span></div>
                        <div>
                            <div class="hc__item-label">Service Area</div>
                            <div class="hc__item-value"><?= e($__addrCC) ?></div>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Form Panel -->
            <div class="hc__form">
                <h3 class="hc__form-heading">Partner With Us</h3>
                <p class="hc__form-sub">Share a few details and our team will reach out about your upcoming projects — no obligation.</p>

                <?php if (!empty($_GET['sent'])): ?>
                    <div class="hc__alert hc__alert--ok">Thank you — your message has been received. We'll be in touch shortly.</div>
                <?php elseif (!empty($_GET['error'])): ?>
                    <div class="hc__alert hc__alert--err"><?= e($_GET['error']) ?></div>
                <?php endif; ?>

                <form method="post" action="sendemail" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="source" value="clients">
                    <input type="hidden" name="form_ts" value="<?= time() ?>">
                    <input class="hc__hp" type="text" name="website" tabindex="-1" autocomplete="off">

                    <div class="hc__grid">
                        <div class="hc__field">
                            <label for="hc-name">Full Name</label>
                            <input id="hc-name" type="text" name="username" placeholder="Your name" required>
                        </div>
                        <div class="hc__field">
                            <label for="hc-company">Company</label>
                            <input id="hc-company" type="text" name="company" placeholder="Company name">
                        </div>
                        <div class="hc__field">
                            <label for="hc-email">Email</label>
                            <input id="hc-email" type="email" name="email" placeholder="you@example.com" required>
                        </div>
                        <div class="hc__field">
                            <label for="hc-phone">Phone</label>
                            <input id="hc-phone" type="tel" name="phone" placeholder="(555) 123-4567">
                        </div>
                        <div class="hc__field hc__field--full">
                            <label for="hc-msg">Project Details</label>
                            <textarea id="hc-msg" name="message" placeholder="Tell us about your upcoming projects, volume, and timelines…"></textarea>
                        </div>
                    </div>

                    <div class="hc__actions">
                        <button type="submit" class="hc__submit">Get in Touch</button>
                        <span class="hc__note">We'll respond within one business day.</span>
                    </div>
                </form>
            </div>

        </div>
    </div>
</section>
<!-- End Home Contact -->
