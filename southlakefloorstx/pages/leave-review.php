<?php
// Public review submission page.
// Reviews submit with is_published = 0; an admin moderates them before
// they appear on /reviews. This stops fake/spam reviews from going live.

$site = rtrim($base_url ?? '/', '/');

$__got = !empty($_GET['submitted']);
$__err = trim((string)($_GET['error'] ?? ''));

$seo = [
    'title'       => 'Leave a Review | Southlake Floors TX',
    'description' => 'Share your experience with Southlake Floors TX. We read every review — good or bad — and use it to improve. All reviews are moderated for authenticity.',
    'keywords'    => 'leave review Southlake Floors, customer feedback flooring contractor, DFW flooring testimonial',
    'breadcrumbs' => [
        ['name' => 'Home',    'url' => ''],
        ['name' => 'Reviews', 'url' => 'reviews'],
        ['name' => 'Leave a Review', 'url' => 'leave-review'],
    ],
    'jsonld' => [
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'WebPage',
            '@id'        => $site . '/leave-review#webpage',
            'url'        => $site . '/leave-review',
            'name'       => 'Leave a Review',
            'description'=> 'Submit a review for Southlake Floors TX.',
            'isPartOf'   => ['@id' => $site . '/#website'],
            'about'      => ['@id' => $site . '/#business'],
            'inLanguage' => 'en-US',
        ],
    ],
];
?>

<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>Leave a Review for Southlake Floors TX — DFW Flooring Contractor</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li><a href="<?= e($base_url) ?>reviews">Reviews</a></li>
            <li>Leave a Review</li>
        </ul>
    </div>
</section>

<style>
.lr-page { background: #ffffff; padding: 60px 0 80px; }
.lr-wrap { max-width: 760px; margin: 0 auto; padding: 0 24px; }

.lr-success {
    background: #faf6ed;
    border: 1px solid #d6c8a0;
    border-left: 4px solid #b28333;
    padding: 22px 26px;
    border-radius: 12px;
    color: #2a2a2a;
    margin-bottom: 28px;
    display: flex;
    gap: 14px;
    align-items: flex-start;
}
.lr-success i { color: #b28333; font-size: 26px; flex: none; }
.lr-success h3 { margin: 0 0 4px; color: #0d0d0d; font-size: 17px; }
.lr-success p  { margin: 0; font-size: 14.5px; line-height: 1.55; color: #5a5a5a; }

.lr-error {
    background: #fee2e2;
    border-left: 4px solid #dc2626;
    color: #991b1b;
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 24px;
    font-size: 14px;
}

.lr-card {
    background: #fff;
    border: 1px solid #ece5d6;
    border-radius: 16px;
    padding: 36px 38px;
    box-shadow: 0 6px 18px rgba(13,13,13,0.04);
}
.lr-card h2 { margin: 0 0 6px; color: #0d0d0d; font-size: 24px; font-weight: 700; letter-spacing: -0.005em; }
.lr-card__sub { margin: 0 0 26px; color: #6a6a6a; font-size: 14.5px; line-height: 1.6; }

.lr-field { margin-bottom: 18px; }
.lr-field label {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 8px;
}
.lr-field label small { font-weight: 500; color: #8b8b8b; font-size: 12px; margin-left: 6px; }
.lr-field input, .lr-field select, .lr-field textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid #e6e6e6;
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    color: #0d0d0d;
    background: #fff;
}
.lr-field textarea { min-height: 140px; resize: vertical; line-height: 1.55; }
.lr-field input:focus, .lr-field select:focus, .lr-field textarea:focus {
    outline: none;
    border-color: #b28333;
    box-shadow: 0 0 0 3px rgba(178,131,51,0.15);
}

.lr-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 600px) { .lr-grid2 { grid-template-columns: 1fr; } }

/* Star rating picker */
.lr-stars {
    display: inline-flex;
    flex-direction: row-reverse;
    gap: 6px;
}
.lr-stars input { position: absolute; opacity: 0; pointer-events: none; }
.lr-stars label {
    cursor: pointer;
    font-size: 30px;
    color: #d6c8a0;
    transition: color 0.15s;
    margin: 0;
    font-weight: normal;
}
.lr-stars label::before { content: '★'; }
.lr-stars input:checked ~ label,
.lr-stars label:hover,
.lr-stars label:hover ~ label { color: #b28333; }

.lr-honeypot { position: absolute; left: -9999px; top: -9999px; width: 0; height: 0; overflow: hidden; }

.lr-submit {
    width: 100%;
    padding: 14px 24px;
    background: #b28333;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.15s;
    font-family: inherit;
    margin-top: 6px;
}
.lr-submit:hover { background: #95702c; }
.lr-note { margin: 14px 0 0; font-size: 12.5px; color: #8b8b8b; line-height: 1.55; text-align: center; }
.lr-note strong { color: #6a6a6a; }
</style>

<section class="lr-page">
    <div class="lr-wrap">

        <?php if ($__got): ?>
        <div class="lr-success">
            <i class="fa-solid fa-circle-check"></i>
            <div>
                <h3>Thanks — your review is in.</h3>
                <p>We read every review before it goes live. Yours will appear on our public reviews page within 1–2 business days. We may reach out by email if we have follow-up questions.</p>
            </div>
        </div>
        <p style="text-align:center;margin:24px 0 0;">
            <a href="<?= e($base_url) ?>reviews" style="color:#95702c;font-weight:600;text-decoration:none;">
                ← Back to all reviews
            </a>
        </p>
        <?php else: ?>

        <?php if ($__err): ?>
        <div class="lr-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($__err) ?></div>
        <?php endif; ?>

        <div class="lr-card">
            <h2>Tell us how we did</h2>
            <p class="lr-card__sub">
                Reviews are moderated for authenticity — fake or paid reviews get rejected. Real feedback (good or bad) goes live within 1–2 business days. Every review helps us, and helps other DFW homeowners pick the right contractor.
            </p>

            <form method="post" action="<?= e($base_url) ?>submit-review" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="form_ts" value="<?= time() ?>">
                <!-- Honeypot — bots fill this; humans never see it (CSS positions offscreen) -->
                <div class="lr-honeypot">
                    <label for="lr-honeypot-website">Website (leave blank)</label>
                    <input id="lr-honeypot-website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="lr-field">
                    <label>Your rating *</label>
                    <div class="lr-stars">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" value="<?= $i ?>" id="lr-star-<?= $i ?>" <?= $i === 5 ? 'checked' : '' ?> required aria-label="<?= $i ?> star<?= $i === 1 ? '' : 's' ?>">
                        <label for="lr-star-<?= $i ?>" title="<?= $i ?> star<?= $i === 1 ? '' : 's' ?>"></label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="lr-grid2">
                    <div class="lr-field">
                        <label>Your name *</label>
                        <input type="text" name="name" required maxlength="100" placeholder="First name + last initial (e.g. Sarah M.)" aria-label="Your name">
                    </div>
                    <div class="lr-field">
                        <label>City *</label>
                        <input type="text" name="location" required maxlength="100" placeholder="Southlake, TX" aria-label="City">
                    </div>
                </div>

                <div class="lr-grid2">
                    <div class="lr-field">
                        <label>Your email <small>(not published)</small></label>
                        <input type="email" name="email" maxlength="190" placeholder="you@example.com" aria-label="Your email">
                    </div>
                    <div class="lr-field">
                        <label>Service we provided *</label>
                        <select name="service" required aria-label="Service we provided">
                            <option value="">— Pick one —</option>
                            <option>Hardwood Flooring</option>
                            <option>Luxury Vinyl Plank</option>
                            <option>Tile &amp; Stone</option>
                            <option>Laminate Flooring</option>
                            <option>Hardwood Refinishing</option>
                            <option>Bathroom / Shower</option>
                            <option>Stairs</option>
                            <option>Epoxy / Garage</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>

                <div class="lr-field">
                    <label>Approximate month our crew was at your home *</label>
                    <input type="month" name="project_month" required min="2018-01" max="<?= date('Y-m') ?>" aria-label="Approximate month of service">
                </div>

                <div class="lr-field">
                    <label>Your review *</label>
                    <textarea name="quote" required maxlength="1500" placeholder="Tell us about the experience — quality of the install, the crew, communication, anything that stood out (good or bad)." aria-label="Your review"></textarea>
                </div>

                <button type="submit" class="lr-submit">
                    <i class="fa-solid fa-paper-plane"></i> Submit review for moderation
                </button>
                <p class="lr-note">
                    <strong>Privacy:</strong> Your email is used only if we need to follow up — never published. Only your name, city, rating, service, and review text appear publicly. <strong>Moderation:</strong> All reviews are screened before going live.
                </p>
            </form>
        </div>
        <?php endif; ?>

    </div>
</section>
