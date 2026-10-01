<?php

// Pull settings (header usually sets these, but footer may be included standalone).
$__logo = $__logo ?? (function_exists('setting') ? setting('logo_path', 'assets/images/logo-2.png') : 'assets/images/logo-2.png');
$__fb   = $__fb   ?? (function_exists('setting') ? setting('social_facebook',  '') : '');
$__ig   = $__ig   ?? (function_exists('setting') ? setting('social_instagram', '') : '');
$__tw   = $__tw   ?? (function_exists('setting') ? setting('social_twitter',   '') : '');
$__yt   = $__yt   ?? (function_exists('setting') ? setting('social_youtube',   '') : '');

?>
<!-- Main Footer -->
<footer class="main-footer">
    <div class="main-footer_bg"></div>
    <div class="auto-container">
        <div class="inner-container">
            <!-- Widgets Section -->
            <div class="widgets-section">
                <div class="row clearfix">

                    <!-- Big Column -->
                    <div class="big-column col-lg-6 col-md-12 col-sm-12">
                        <div class="row clearfix">

                            <!-- Footer Column -->
                            <div class="footer_column col-lg-6 col-md-6 col-sm-12">
                                <div class="footer-widget footer-two_logo-widget">
                                    <div class="footer-logo"><a href="<?= e($base_url ?? '/') ?>" aria-label="Southlake Floors TX — Home"><img
                                                src="<?= e(asset_url($__logo)) ?>" alt="Southlake Floors TX" width="160" height="60" style="max-width:160px;max-height:60px;width:auto;height:auto;object-fit:contain"></a></div>
                                    <div class="footer-text">Over 20 Years of experience we’ll ensure you get the best
                                        guidance interior design</div>
                                    <ul class="footer-list">
                                        <li><a href="contact">Room Visualizer</a></li>
                                        <li><a href="contact">Flooring Samples</a></li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Footer Column -->
                            <div class="footer_column col-lg-6 col-md-6 col-sm-12">
                                <div class="footer-widget links-widget">
                                    <h3 class="footer-title">links</h3>
                                    <ul class="footer-list">
                                        <li><a href="about">About Us</a></li>
                                        <li><a href="flooringservices">Flooring Services</a></li>
                                        <li><a href="projectsgallery">Project Gallery</a></li>
                                        <li><a href="blog">Blog</a></li>
                                        <li><a href="contact">Contact Us</a></li>
                                        <li><a href="<?= $base_url ?>admin/login.php" rel="nofollow noindex">Login</a></li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Big Column -->
                    <div class="big-column col-lg-6 col-md-12 col-sm-12">
                        <div class="row clearfix">

                            <!-- Footer Column -->
                            <div class="footer_column col-lg-6 col-md-6 col-sm-12">
                                <div class="footer-widget links-widget">
                                    <h3 class="footer-title">More</h3>
                                    <ul class="footer-list">
                                        <li><a href="service-areas">Service Areas</a></li>
                                        <li><a href="reviews">Reviews</a></li>
                                        <li><a href="leave-review">Leave a Review</a></li>
                                        <li><a href="faq">FAQ</a></li>
                                        <li><a href="privacy">Privacy Policy</a></li>
                                        <li><a href="terms">Terms</a></li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Footer Column -->
                            <div class="footer_column col-lg-6 col-md-6 col-sm-12">
                                <div class="footer-widget newsletter-widget">
                                    <h3 class="footer-title">newsletter</h3>
                                    <div class="newsletter-text">Subscribe to our weekly newsletter today!</div>
                                    <div class="newsletter-box">
                                        <form method="get" action="contact">
                                            <div class="form-group">
                                                <label for="footer-newsletter-email" class="sr-only">Email address for newsletter</label>
                                                <input id="footer-newsletter-email" type="email" name="email" value=""
                                                    placeholder="Email Address" aria-label="Email address for newsletter" required>
                                                <button type="submit" class="theme-btn">Subscribe</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- NAP + service area + popular services — styled like the rest of the footer -->
    <?php
    $__napPhone = function_exists('setting') ? setting('contact_phone',   '') : '';
    $__napEmail = function_exists('setting') ? setting('contact_email',   'southlakefloorstx@gmail.com') : 'southlakefloorstx@gmail.com';
    $__napAddr  = function_exists('setting') ? setting('contact_address', '') : '';
    $__napHref  = function_exists('tel_href') && $__napPhone ? tel_href($__napPhone) : $__napPhone;
    ?>
<div class="footer-bottom">
        <div class="auto-container">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="main-footer_copyright">&copy;2026 Southlake Floors TX. All Rights Reserved</div>
                <!-- Footer Socials -->
                <?php if ($__fb || $__ig || $__tw || $__yt): ?>
                <div class="footer_socials">
                    <span>Social</span>
                    <?php if ($__fb): ?><a class="fa-brands fa-facebook-f fa-fw" href="<?= e($__fb) ?>" target="_blank" rel="noopener" aria-label="Facebook"><span class="sr-only">Facebook</span></a><?php endif; ?>
                    <?php if ($__ig): ?><a class="fa-brands fa-instagram fa-fw"  href="<?= e($__ig) ?>" target="_blank" rel="noopener" aria-label="Instagram"><span class="sr-only">Instagram</span></a><?php endif; ?>
                    <?php if ($__tw): ?><a class="fa-brands fa-twitter fa-fw"    href="<?= e($__tw) ?>" target="_blank" rel="noopener" aria-label="Twitter"><span class="sr-only">Twitter</span></a><?php endif; ?>
                    <?php if ($__yt): ?><a class="fa-brands fa-youtube fa-fw"    href="<?= e($__yt) ?>" target="_blank" rel="noopener" aria-label="YouTube"><span class="sr-only">YouTube</span></a><?php endif; ?>
                       <a class="fa-brands fa-houzz fa-fw"
                           href="https://www.houzz.com/pro/southlakefloors/southlake-floor-tx"
                           target="_blank"
                           rel="noopener"
                           aria-label="Houzz">
                           <span class="sr-only">Houzz</span>
                        </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="main-footer_credit">
                Developed by <a href="https://ahmadalkhatib.dev/" target="_blank" rel="noopener">Ahmad Alkhatib</a>
            </div>
        </div>
    </div>
</footer>
<!-- End Footer Style -->

</div>
<!-- End PageWrapper -->

<?php
$__fcPhone = function_exists('setting') ? setting('contact_phone',   '')                              : '';
$__fcEmail = function_exists('setting') ? setting('contact_email',   'southlakefloorstx@gmail.com')   : 'southlakefloorstx@gmail.com';
$__fcAddr  = function_exists('setting') ? setting('contact_address', '')                              : '';
?>

<style>
/* ===== Sticky quote button (bottom-right so it won't clash with the left rail) ===== */
.sticky-quote {
    position: fixed;
    z-index: 998;
    bottom: 24px;
    right: 24px;
    left: auto;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 22px;
    background: #b28333;
    color: #fff !important;
    font-size: 14.5px;
    font-weight: 700;
    letter-spacing: 0.02em;
    border-radius: 999px;
    box-shadow: 0 12px 28px rgba(178, 131, 51, 0.42);
    text-decoration: none;
    transition: background 0.15s, transform 0.15s, box-shadow 0.15s, padding 0.25s ease, gap 0.25s ease;
    overflow: hidden;
}
.sticky-quote:hover {
    background: #95702c;
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow: 0 18px 36px rgba(178, 131, 51, 0.5);
}
.sticky-quote i { font-size: 14px; flex: none; }
.sticky-quote__label { white-space: nowrap; }

/* Mobile: show only the icon by default; expand to full pill when "open" */
@media (max-width: 768px) {
    .sticky-quote {
        right: 16px;
        bottom: 16px;
        left: auto;
        width: 56px;
        height: 56px;
        padding: 0;
        gap: 0;
        justify-content: center;
        border-radius: 50%;
        font-size: 14px;
    }
    .sticky-quote i { font-size: 18px; }
    .sticky-quote__label {
        max-width: 0;
        opacity: 0;
        transition: max-width 0.3s ease, opacity 0.2s ease, margin-left 0.3s ease;
        margin-left: 0;
    }
    .sticky-quote.is-open {
        width: auto;
        padding: 0 22px 0 18px;
        gap: 10px;
        border-radius: 999px;
    }
    .sticky-quote.is-open .sticky-quote__label {
        max-width: 200px;
        opacity: 1;
        margin-left: 4px;
    }
}
@media (hover: none), (pointer: coarse) {
    .sticky-quote:hover { transform: none; }
}

/* ===== Floating contacts — fixed rail on the LEFT edge, vertically centered ===== */
.floating-contacts {
    position: fixed;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    right: auto;
    bottom: auto;
    display: flex;
    flex-direction: column;
    gap: 8px;
    z-index: 997;
}
.floating-contacts .fc__btn {
    display: flex;
    align-items: center;
    width: 46px;
    height: 46px;
    padding: 0;
    background: #b28333;
    color: #fff !important;
    border-radius: 0 8px 8px 0;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18);
    overflow: hidden;
    text-decoration: none;
    transition: width 0.3s ease, padding 0.3s ease, background 0.15s;
}
.floating-contacts .fc__btn i {
    min-width: 46px;
    text-align: center;
    font-size: 16px;
    flex: none;
}
.floating-contacts .fc__label {
    max-width: 0;
    opacity: 0;
    white-space: nowrap;
    font-size: 13.5px;
    font-weight: 600;
    transition: max-width 0.3s ease, opacity 0.2s ease;
}
.floating-contacts .fc__btn:hover {
    width: auto;
    padding-right: 16px;
    background: #95702c;
    color: #fff !important;
}
.floating-contacts .fc__btn:hover .fc__label {
    max-width: 280px;
    opacity: 1;
}

/* Mobile: icons only, slightly smaller */
@media (max-width: 768px) {
    .floating-contacts { gap: 6px; }
    .floating-contacts .fc__btn { width: 40px; height: 40px; }
    .floating-contacts .fc__btn i { min-width: 40px; font-size: 15px; }
    .floating-contacts .fc__btn:hover { width: 40px; padding-right: 0; }
    .floating-contacts .fc__btn:hover .fc__label { max-width: 0; opacity: 0; }
}
</style>

<script>
(function () {
    var btn = document.querySelector('.sticky-quote');
    if (!btn) return;

    // Only collapse-on-mobile behaviour. Desktop ignores it.
    var mq = window.matchMedia('(max-width: 768px)');

    btn.addEventListener('click', function (e) {
        if (!mq.matches) return;          // desktop: just navigate
        if (btn.classList.contains('is-open')) return; // 2nd tap: navigate
        e.preventDefault();
        btn.classList.add('is-open');
    });

    // Tapping anywhere outside collapses it back
    document.addEventListener('click', function (e) {
        if (!mq.matches) return;
        if (!btn.classList.contains('is-open')) return;
        if (e.target.closest('.sticky-quote')) return;
        btn.classList.remove('is-open');
    });

    // Reset on resize back to desktop
    mq.addEventListener && mq.addEventListener('change', function (m) {
        if (!m.matches) btn.classList.remove('is-open');
    });
})();
</script>

<?php if ($__fcPhone || $__fcEmail || $__fcAddr): ?>
<div class="floating-contacts" role="navigation" aria-label="Quick contact">
    <?php if ($__fcPhone): ?>
    <a class="fc__btn" href="tel:<?= e(preg_replace('/[^+\d]/', '', $__fcPhone)) ?>" aria-label="Call us">
        <i class="fa-solid fa-phone" aria-hidden="true"></i>
        <span class="fc__label"><?= e($__fcPhone) ?></span>
    </a>
    <?php endif; ?>
    <?php if ($__fcEmail): ?>
    <a class="fc__btn" href="mailto:<?= e($__fcEmail) ?>" aria-label="Email us">
        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
        <span class="fc__label"><?= e($__fcEmail) ?></span>
    </a>
    <?php endif; ?>
    <?php if ($__fcAddr): ?>
    <a class="fc__btn" href="https://www.google.com/maps/search/?api=1&query=<?= e(urlencode($__fcAddr)) ?>" target="_blank" rel="noopener" aria-label="Find us on the map">
        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
        <span class="fc__label"><?= e($__fcAddr) ?></span>
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- All scripts use `defer` so they (1) download in parallel, and (2) execute after
     the document is parsed and in source order. Big TBT/FCP win. -->
<script defer src="<?= $base_url ?>assets/js/jquery.js"></script>
<script defer src="<?= $base_url ?>assets/js/popper.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/bootstrap.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/appear.js"></script>
<script defer src="<?= $base_url ?>assets/js/parallax.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/tilt.jquery.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/jquery.paroller.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/wow.js"></script>
<script defer src="<?= $base_url ?>assets/js/isotope.js"></script>
<script defer src="<?= $base_url ?>assets/js/swiper.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/odometer.js"></script>
<script defer src="<?= $base_url ?>assets/js/parallax-scroll.js"></script>

<script defer src="<?= $base_url ?>assets/js/gsap.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/SplitText.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/ScrollTrigger.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/ScrollToPlugin.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/ScrollSmoother.min.js"></script>

<script defer src="<?= $base_url ?>assets/js/magnific-popup.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/jquery.meanmenu.min.js"></script>
<script defer src="<?= $base_url ?>assets/js/nav-tool.js"></script>
<script defer src="<?= $base_url ?>assets/js/jquery-ui.js"></script>
<script defer src="<?= $base_url ?>assets/js/jquery.countdown.js"></script>
<script defer src="<?= $base_url ?>assets/js/element-in-view.js"></script>
<script defer src="<?= $base_url ?>assets/js/color-settings.js"></script>
<?php
$__isLocalJs = isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);
$__jsV = $__isLocalJs ? time() : (@filemtime(__DIR__ . '/../assets/js/script.js') ?: time());
?>
<script defer src="<?= $base_url ?>assets/js/script.js?v=<?= $__jsV ?>"></script>
</body>

</html>