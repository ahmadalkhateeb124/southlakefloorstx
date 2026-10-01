<?php
$services = [];
try {
    $services = $pdo->query("SELECT id, slug, title, short_description, featured_image, featured_thumb FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
} catch (Throwable $e) {
    $services = [];
}

$__site = rtrim($base_url ?? '/', '/');

$seo = [
    'title' => 'Flooring Services in Dallas–Fort Worth TX | Hardwood, Vinyl Plank, Tile & Laminate Installation',

    'description' => 'Expert flooring installation services across Dallas–Fort Worth TX. We install hardwood, luxury vinyl plank (LVP), tile, and laminate flooring in Dallas, Fort Worth, Plano, Frisco, Keller, Grapevine & surrounding areas. Free in-home estimates available.',

    'keywords' => 'flooring services Dallas TX, flooring installation Dallas Fort Worth, hardwood flooring installer DFW, luxury vinyl plank installation Plano Frisco, tile flooring contractor Texas, laminate flooring installation Dallas, flooring company near me DFW, flooring contractor Keller Grapevine',

    'canonical' => $__site . '/flooringservices',

    'breadcrumbs' => [
        ['name' => 'Home', 'url' => ''],
        ['name' => 'Flooring Services', 'url' => 'flooringservices'],
    ],

    'jsonld' => [
        [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            '@id' => $__site . '/flooringservices#webpage',
            'url' => $__site . '/flooringservices',
            'name' => 'Flooring Services Dallas–Fort Worth TX',
            'description' => 'Complete flooring installation services including hardwood, vinyl plank, tile, and laminate across DFW.',
            'isPartOf' => ['@id' => $__site . '/#website'],
            'about' => ['@id' => $__site . '/#business'],
            'inLanguage' => 'en-US',
        ],

        // 🔥 NEW: SERVICE SCHEMA (VERY IMPORTANT FOR RANKING)
        [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => 'Flooring Installation Services',
            'provider' => ['@id' => $__site . '/#business'],
            'areaServed' => [
                'Dallas',
                'Fort Worth',
                'Plano',
                'Frisco',
                'Keller',
                'Grapevine',
                'Colleyville',
                'Southlake'
            ],
            'serviceType' => [
                'Hardwood Flooring Installation',
                'Luxury Vinyl Plank Installation',
                'Tile Flooring Installation',
                'Laminate Flooring Installation'
            ]
        ]
    ],
];
?>
<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">

    <div class="auto-container">

        <h1>
            Professional Flooring Services in Dallas–Fort Worth TX | Hardwood, Vinyl, Tile & Laminate Installation
        </h1>

        <ul class="bread-crumb clearfix">

            <li>
                <a href="index">Home</a>
            </li>

            <li>
                <a href="flooringservices">Flooring Services</a>
            </li>

            <li>
                Dallas–Fort Worth TX
            </li>

        </ul>

    </div>

</section>
<!-- End Page Title -->

	<!-- Services Grid -->
<section class="svc-grid-section">
	<div class="auto-container">

		<?php if (!$services): ?>

            <!-- EMPTY STATE (SEO OPTIMIZED + LOCAL INTENT STRONG) -->
            <div class="empty-state">

                <div class="empty-state__icon">
                    <i class="flaticon-wood-1"></i>
                </div>

                <h3 class="empty-state__title">
                    Professional Flooring Installation Services in Dallas–Fort Worth TX
                </h3>

                <p class="empty-state__text">
                    We specialize in hardwood flooring, luxury vinyl plank (LVP), tile, and laminate installation across
                    Dallas, Fort Worth, Plano, Frisco, Keller, Grapevine, and surrounding Texas cities. Get expert flooring
                    contractor service with free in-home estimates.
                </p>

                <div class="empty-state__actions">

                    <a href="contact" class="theme-btn btn-style-one">
                        <span class="btn-wrap">
                            <span class="text-one">Get Free Flooring Estimate in Dallas–Fort Worth TX</span>
                            <span class="text-two">Get Free Flooring Estimate in Dallas–Fort Worth TX</span>
                        </span>
                    </a>

                    <?php $__phoneE = setting('contact_phone', '');
                    if ($__phoneE): ?>
                        <a href="tel:<?= e(tel_href($__phoneE)) ?>" class="empty-state__phone">
                            <i class="flaticon-telephone"></i> <?= e($__phoneE) ?>
                        </a>
                    <?php endif; ?>

                </div>

            </div>

        <?php else: ?>

            <!-- SERVICE GRID -->
            <div class="svc-catalog">

                <?php foreach ($services as $i => $s):

                    $img = $s['featured_image'] ?: $s['featured_thumb'] ?: 'assets/images/resource/service-12.jpg';
                    $href = 'services/' . rawurlencode($s['slug']);
                    $desc = trim((string) ($s['short_description'] ?? ''));

                    ?>

                    <article class="svc-card" itemscope itemtype="https://schema.org/Service">

                        <!-- Provider (IMPORTANT FOR SEO AUTHORITY) -->
                        <meta itemprop="provider" content="Flooring Contractor Dallas–Fort Worth TX">

                        <a class="svc-card__img-wrap" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">

                            <img src="<?= e(asset_url($img)) ?>"
                                alt="<?= e($s['title']) ?> flooring installation Dallas–Fort Worth TX"
                                loading="<?= $i < 6 ? 'eager' : 'lazy' ?>" itemprop="image">

                        </a>

                        <div class="svc-card__body">

                            <h2 class="svc-card__title" itemprop="name">
                                <a href="<?= e($href) ?>">
                                    <?= e($s['title']) ?> Installation in Dallas–Fort Worth TX
                                </a>
                            </h2>

                            <?php if ($desc !== ''): ?>
                                <p class="svc-card__desc" itemprop="description">
                                    <?= e($desc) ?>
                                </p>
                            <?php endif; ?>

                            <div class="svc-card__footer">
                                <a class="svc-card__link" href="<?= e($href) ?>">
                                    Explore flooring service <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>

                        </div>

                        <meta itemprop="areaServed" content="Dallas–Fort Worth TX">
                        <meta itemprop="serviceType" content="Flooring Installation">

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>
	<style>
	.svc-grid-section { padding: 70px 0 80px; background: #fff; }

	.svc-catalog {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 28px;
	}

	.svc-card {
		display: flex;
		flex-direction: column;
		background: #fff;
		border: 1px solid #ece5d6;
		border-radius: 14px;
		overflow: hidden;
		transition: box-shadow .25s, transform .25s, border-color .25s;
	}
	.svc-card:hover {
		box-shadow: 0 16px 40px rgba(13,13,13,.09);
		transform: translateY(-4px);
		border-color: #d6c8a0;
	}

	/* Image */
	.svc-card__img-wrap {
		display: block;
		overflow: hidden;
		aspect-ratio: 16 / 10;
		background: #f5ebde;
	}
	.svc-card__img-wrap img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
		transition: transform .55s ease;
	}
	.svc-card:hover .svc-card__img-wrap img { transform: scale(1.05); }

	/* Body */
	.svc-card__body {
		padding: 22px 22px 20px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.svc-card__title {
		margin: 0 0 10px;
		font-size: 18px;
		font-weight: 700;
		line-height: 1.3;
		letter-spacing: -0.005em;
	}
	.svc-card__title a { color: #0d0d0d; text-decoration: none; }
	.svc-card__title a:hover { color: #b28333; }

	.svc-card__desc {
		margin: 0 0 18px;
		color: #5a5a5a;
		font-size: 14px;
		line-height: 1.65;
		flex: 1;
		display: -webkit-box;
		-webkit-line-clamp: 3;
		line-clamp: 3;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}

	/* Footer row: price + link */
	.svc-card__footer {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
		padding-top: 14px;
		border-top: 1px solid #f0e9d9;
		margin-top: auto;
		flex-wrap: wrap;
	}

.svc-card__link {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		font-size: 13px;
		font-weight: 700;
		color: #b28333;
		text-decoration: none;
		transition: gap .2s, color .15s;
		white-space: nowrap;
	}
	.svc-card__link:hover { color: #95702c; gap: 10px; }

	/* Responsive */
	@media (max-width: 1100px) {
		.svc-catalog { grid-template-columns: repeat(2, 1fr); gap: 22px; }
	}
	@media (max-width: 600px) {
		.svc-grid-section { padding: 50px 0 60px; }
		.svc-catalog { grid-template-columns: 1fr; gap: 18px; }
		.svc-card__body { padding: 18px 18px 16px; }
	}
	@media (hover: none), (pointer: coarse) {
		.svc-card:hover { transform: none; box-shadow: none; }
		.svc-card:hover .svc-card__img-wrap img { transform: none; }
	}
	</style>
	<!-- End Services Grid -->

	<!-- Home Contact -->
	<?php
	$__phoneF = setting('contact_phone', '');
	$__addrF  = setting('contact_address', '');
	$__emailF = setting('contact_email', 'southlakefloorstx@gmail.com');
	?>
	<section class="hc">
		<div class="auto-container">
			<div class="hc__wrap">

				<!-- Info Panel -->
				<div class="hc__info">
					<div class="hc__eyebrow"><i class="flaticon-wood-1"></i> Get in Touch</div>
					<h2 class="hc__title">Request Your Free Flooring Estimate</h2>
					<p class="hc__lead">Serving Southlake, Keller, Grapevine, Colleyville, and the greater DFW area. Tell us about your project and we'll follow up within one business day.</p>

					<ul class="hc__items">
						<?php if ($__phoneF): ?>
						<li class="hc__item">
							<div class="hc__item-ico"><span class="flaticon-telephone"></span></div>
							<div>
								<div class="hc__item-label">Call Anytime</div>
								<div class="hc__item-value"><a href="tel:<?= e(tel_href($__phoneF)) ?>"><?= e($__phoneF) ?></a></div>
							</div>
						</li>
						<?php endif; ?>
						<li class="hc__item">
							<div class="hc__item-ico"><span class="flaticon-comment"></span></div>
							<div>
								<div class="hc__item-label">Email Us</div>
								<div class="hc__item-value"><a href="mailto:<?= e($__emailF) ?>"><?= e($__emailF) ?></a></div>
							</div>
						</li>
						<?php if ($__addrF): ?>
						<li class="hc__item">
							<div class="hc__item-ico"><span class="flaticon-pin"></span></div>
							<div>
								<div class="hc__item-label">Service Area</div>
								<div class="hc__item-value"><?= e($__addrF) ?></div>
							</div>
						</li>
						<?php endif; ?>
					</ul>
				</div>

				<!-- Form Panel -->
				<div class="hc__form">
					<h3 class="hc__form-heading">Tell Us About Your Project</h3>
					<p class="hc__form-sub">Share a few details and our team will reach out with recommendations and pricing — no obligation.</p>

					<?php if (!empty($_GET['sent'])): ?>
						<div class="hc__alert hc__alert--ok">Thank you — your request has been received. We'll be in touch shortly.</div>
					<?php elseif (!empty($_GET['error'])): ?>
						<div class="hc__alert hc__alert--err"><?= e($_GET['error']) ?></div>
					<?php endif; ?>

					<form method="post" action="sendemail" novalidate>
						<?= csrf_field() ?>
						<input type="hidden" name="source" value="flooringservices">
						<input type="hidden" name="form_ts" value="<?= time() ?>">
						<input class="hc__hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-label="Leave this field blank">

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
								<textarea id="hc-msg" name="message" placeholder="Rooms, approximate square footage, timeline, questions…"></textarea>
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
