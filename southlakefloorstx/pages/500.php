<?php
$seo = [
    'title'       => 'Something Went Wrong | Southlake Floors TX',
    'description' => 'We hit an unexpected issue. Try again in a moment, or reach out directly — we\'re happy to help.',
    'noindex'     => true,
];
http_response_code(500);
?>

    <!-- Page Title -->
    <section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
        <div class="auto-container">
            <h2>Something Went Wrong</h2>
            <ul class="bread-crumb clearfix">
                <li><a href="index">Home</a></li>
                <li>500</li>
            </ul>
        </div>
    </section>
    <!-- End Page Title -->

    <!-- Error Section -->
    <div class="error-section">
        <div class="auto-container">
            <div class="content">
                <div style="margin:0 auto 30px;width:150px;height:150px;border-radius:50%;background:linear-gradient(135deg,#fff5e3 0%,#fde7c1 100%);display:grid;place-items:center;box-shadow:0 18px 40px rgba(178,131,51,.22);">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size:62px;color:#b28333"></i>
                </div>
                <h3>Our floors are solid — the server hit a splinter.</h3>
                <div class="text">
                    Something unexpected happened on our end. It's not your fault, and we're on it.
                    Try again in a minute, or reach out directly and we'll take care of whatever you needed.
                </div>

                <?php
                $__phone500 = function_exists('setting') ? setting('contact_phone', '') : '';
                $__email500 = function_exists('setting') ? setting('contact_email', 'southlakefloorstx@gmail.com') : 'southlakefloorstx@gmail.com';
                ?>
                <ul style="list-style:none;padding:0;margin:30px 0;display:flex;gap:18px;flex-wrap:wrap;justify-content:center;">
                    <?php if ($__phone500): ?>
                    <li>
                        <a href="tel:<?= e(function_exists('tel_href') ? tel_href($__phone500) : $__phone500) ?>"
                           style="display:inline-flex;align-items:center;gap:10px;padding:12px 22px;border:1px solid #ece5d6;border-radius:12px;background:#fffdf9;color:#0d0d0d;text-decoration:none;font-weight:600;">
                            <i class="fa fa-phone" style="color:#b28333"></i> <?= e($__phone500) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li>
                        <a href="mailto:<?= e($__email500) ?>"
                           style="display:inline-flex;align-items:center;gap:10px;padding:12px 22px;border:1px solid #ece5d6;border-radius:12px;background:#fffdf9;color:#0d0d0d;text-decoration:none;font-weight:600;">
                            <i class="fa fa-envelope" style="color:#b28333"></i> <?= e($__email500) ?>
                        </a>
                    </li>
                </ul>

                <!-- Button Box -->
                <div class="button-box text-center">
                    <a href="index" class="theme-btn btn-style-one">
                        <span class="btn-wrap">
                            <span class="text-one">Back To Home</span>
                            <span class="text-two">Back To Home</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Error Section -->
