<?php
$__site = rtrim($base_url ?? '/', '/');
$seo = [
    'title'       => 'Free Flooring Estimate Dallas Fort Worth TX | Contact Us',
    'description' => 'Get a free in-home flooring estimate anywhere in DFW — Dallas, Fort Worth, Plano, Frisco, Keller, Grapevine & surrounding cities. Hardwood, LVP, tile & laminate. Same-day response.',
    'keywords'    => 'free flooring estimate Dallas TX, flooring quote Fort Worth, flooring contractor contact DFW, hardwood installation quote Plano, tile flooring estimate Frisco TX, flooring company near me DFW',
    'jsonld' => [
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'ContactPage',
            '@id'        => $__site . '/contact#webpage',
            'url'        => $__site . '/contact',
            'name'       => 'Contact Southlake Floors TX',
            'description'=> 'Request a free flooring estimate anywhere in DFW.',
            'isPartOf'   => ['@id' => $__site . '/#website'],
            'about'      => ['@id' => $__site . '/#business'],
            'mainEntity' => ['@id' => $__site . '/#business'],
            'inLanguage' => 'en-US',
        ],
    ],
];
?>

<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>Free Flooring Estimate — Dallas, Fort Worth &amp; All of DFW</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li>Contact Us</li>
        </ul>
    </div>
</section>
<!-- End Page Title -->

<!-- Map One -->
<section class="map-one">
    <div class="auto-container">
        <div class="row clearfix">

            <!-- Info Column -->
            <div class="info-column col-lg-5 col-md-12 col-sm-12">
                <div class="info-column_inner">
                    <h3 class="map-one_title">Get Your Free Flooring Estimate Today</h3>
                    <div class="map-one_text">Have a flooring project in mind? Call, email, or send us the form below — our Southlake team will get back to you quickly.</div>
                    <?php $__phoneC = setting('contact_phone', ''); $__addrC = setting('contact_address', ''); ?>
                    <ul class="map-one_info">
                        <?php if ($__addrC): ?>
                        <li>
                            <span class="icon flaticon-map"></span>
                            <strong>Address</strong>
                            <?= e($__addrC) ?>
                        </li>
                        <?php endif; ?>
                        <li>
                            <span class="icon flaticon-telephone-1"></span>
                            <strong>Contact</strong>
                            <?php if ($__phoneC): ?><a href="tel:<?= e(tel_href($__phoneC)) ?>"><?= e($__phoneC) ?></a> <br><?php endif; ?>
                            <a href="mailto:southlakefloorstx@gmail.com">southlakefloorstx@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Map -->
            <?php
            $__mapDefault = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28458103.444310833!2d-120.79137996523703!3d29.461234498288565!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x864dd7e42984368b%3A0x64fc7ee5669afe60!2sSouthlake%20Floors%20TX!5e0!3m2!1sen!2sjo!4v1779350563225!5m2!1sen!2sjo';
            $__mapSrc = function_exists('setting') ? trim((string)setting('contact_map_embed', '')) : '';
            if ($__mapSrc === '') $__mapSrc = $__mapDefault;
            ?>
            <div class="map-column col-lg-7 col-md-12 col-sm-12">
                <div class="map-column_inner">
                    <iframe src="<?= e($__mapSrc) ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Our location on the map"></iframe>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- End Map One -->

<!-- Home Contact -->
<?php
$__phone2 = setting('contact_phone', '');
$__addr2  = setting('contact_address', '');
$__email2 = setting('contact_email', 'southlakefloorstx@gmail.com');
?>
<section class="hc">
    <div class="auto-container">
        <div class="hc__wrap">

            <!-- Info Panel -->
            <div class="hc__info">
                <div class="hc__eyebrow"><i class="flaticon-wood-1"></i> Talk to Our Team</div>
                <h2 class="hc__title">Talk to a DFW Flooring Expert — Free Estimate, No Obligation</h2>
                <p class="hc__lead">Tell us about your floors and we'll follow up with recommendations, pricing, and scheduling — no pressure, no obligation.</p>

                <ul class="hc__items">
                    <?php if ($__phone2): ?>
                    <li class="hc__item">
                        <div class="hc__item-ico"><span class="flaticon-telephone"></span></div>
                        <div>
                            <div class="hc__item-label">Call Anytime</div>
                            <div class="hc__item-value"><a href="tel:<?= e(tel_href($__phone2)) ?>"><?= e($__phone2) ?></a></div>
                        </div>
                    </li>
                    <?php endif; ?>
                    <li class="hc__item">
                        <div class="hc__item-ico"><span class="flaticon-comment"></span></div>
                        <div>
                            <div class="hc__item-label">Email Us</div>
                            <div class="hc__item-value"><a href="mailto:<?= e($__email2) ?>"><?= e($__email2) ?></a></div>
                        </div>
                    </li>
                    <?php if ($__addr2): ?>
                    <li class="hc__item">
                        <div class="hc__item-ico"><span class="flaticon-pin"></span></div>
                        <div>
                            <div class="hc__item-label">Service Area</div>
                            <div class="hc__item-value"><?= e($__addr2) ?></div>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Form Panel -->
            <div class="hc__form">
                <h3 class="hc__form-heading">Get a Free Estimate</h3>
                <p class="hc__form-sub">Share a few details and our team will reach out with recommendations and pricing — no obligation.</p>

                <?php if (!empty($_GET['sent'])): ?>
                    <div class="hc__alert hc__alert--ok">Thank you — your request has been received. Our team will contact you shortly.</div>
                <?php elseif (!empty($_GET['error'])): ?>
                    <div class="hc__alert hc__alert--err"><?= e($_GET['error']) ?></div>
                <?php endif; ?>

                <form method="post" action="sendemail" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="source" value="contact">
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
                                <option>Hardwood Refinishing</option>
                                <option>Something Else</option>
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

