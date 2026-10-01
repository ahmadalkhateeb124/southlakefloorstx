<?php
$__faqRows = faq_items_all();

// Fallback to the original static copy if the admin has nothing configured.
if (!$__faqRows) {
    $__fallback = [
        ['question' => 'Which flooring is best for high-traffic areas in my DFW home?', 'answer' => 'Luxury vinyl plank (LVP), porcelain tile, and quality laminate are our top picks for hallways, kitchens, and family rooms. They resist scratches, moisture, and daily wear while still looking great for years. Our team will recommend the right option based on your lifestyle and budget.'],
        ['question' => 'How long does a typical flooring installation take?', 'answer' => 'Most residential projects are completed in 2–5 days, depending on square footage, subfloor condition, and material type. Hardwood and tile generally take a bit longer than LVP or laminate. We\'ll give you a clear timeline before work begins.'],
        ['question' => 'Do you provide free in-home estimates?', 'answer' => 'Yes — we offer free, no-obligation estimates across Southlake, Keller, Grapevine, Colleyville, Westlake, and the surrounding DFW area.'],
        ['question' => 'Can you install new floors over existing flooring?', 'answer' => 'In some cases, yes — LVP and laminate can sometimes go over tile or vinyl if the surface is level and sound. Hardwood and tile typically require removing the old flooring.'],
    ];
    $__faqRows = $__fallback;
}

// JSON-LD FAQPage — Google's rich-result spec. One <Question> per FAQ,
// each with a single <acceptedAnswer>. Plain text in the answer wins over
// HTML for consistent rich-result eligibility.
$__faqMain = [];
foreach ($__faqRows as $it) {
    $__q = trim((string)$it['question']);
    $__a = trim(preg_replace('/\s+/', ' ', strip_tags((string)$it['answer'])));
    if ($__q === '' || $__a === '') continue;
    $__faqMain[] = [
        '@type' => 'Question',
        'name'  => $__q,
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text'  => $__a,
        ],
    ];
}

$seo = [
    'title'       => 'Flooring FAQ | Southlake Floors TX — ' . count($__faqRows) . ' Common Questions Answered',
    'description' => 'Answers to the most-asked questions about hardwood, vinyl, tile, laminate, epoxy, stairs, refinishing, and flooring installation across Southlake and the DFW area.',
    'keywords'    => 'flooring FAQ, flooring questions Southlake, hardwood vs engineered, vinyl plank waterproof, flooring cost DFW, refinishing frequency, epoxy garage floor, pet friendly flooring, radiant heat flooring, dustless sanding',
    'breadcrumbs' => [
        ['name' => 'Home', 'url' => ''],
        ['name' => 'FAQ',  'url' => 'faq'],
    ],
    'jsonld' => [
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            '@id'        => rtrim($base_url ?? '/', '/') . '/faq#faq',
            'mainEntity' => $__faqMain,
        ],
        [
            '@context'   => 'https://schema.org',
            '@type'      => 'WebPage',
            '@id'        => rtrim($base_url ?? '/', '/') . '/faq#webpage',
            'url'        => rtrim($base_url ?? '/', '/') . '/faq',
            'name'       => 'Flooring FAQ — Southlake Floors TX',
            'isPartOf'   => ['@id' => rtrim($base_url ?? '/', '/') . '/#website'],
            'about'      => ['@id' => rtrim($base_url ?? '/', '/') . '/#business'],
            'mainEntity' => ['@id' => rtrim($base_url ?? '/', '/') . '/faq#faq'],
            'inLanguage' => 'en-US',
        ],
    ],
];

// Split FAQs into two columns for display.
$__half      = (int)ceil(count($__faqRows) / 2);
$__faqLeft   = array_slice($__faqRows, 0, $__half);
$__faqRight  = array_slice($__faqRows, $__half);
?>

    <!-- Page Title -->
    <section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
        <div class="auto-container">
            <h1>Flooring FAQ — Common Questions About Installation in DFW</h1>
            <ul class="bread-crumb clearfix">
                <li><a href="<?= e($base_url) ?>">Home</a></li>
                <li>FAQ</li>
            </ul>
        </div>
    </section>
    <!-- End Page Title -->

    <!-- Faq One -->
    <section class="faq-one">
        <div class="auto-container">
            <div class="title-box">
                <h3>Frequently Asked Flooring Questions</h3>
                <div class="text">Planning a flooring project in Southlake or the DFW area? Below are the questions our customers ask most — if you don't see yours, reach out and we'll be glad to help.</div>
            </div>
            <div class="faq-one_icon">
                <img src="assets/images/icons/faq.png" alt="Flooring FAQ" width="120" height="120" loading="lazy" />
            </div>
            <div class="row clearfix">
                <!-- Column -->
                <div class="column col-lg-6 col-md-12 col-sm-12">
                    <h4>Flooring Materials &amp; Choices</h4>
                    <ul class="accordion-box style-two">
                        <?php foreach ($__faqLeft as $__i => $__it):
                            $__active = $__i === 0; ?>
                        <li class="accordion block<?= $__active ? ' active-block' : '' ?>">
                            <div class="acc-btn<?= $__active ? ' active' : '' ?>"><div class="icon-outer"><span class="icon flaticon-arrow-down"></span></div> <?= e($__it['question']) ?></div>
                            <div class="acc-content<?= $__active ? ' current' : '' ?>">
                                <div class="content">
                                    <p><?= nl2br(e($__it['answer'])) ?></p>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <!-- Column -->
                <div class="column col-lg-6 col-md-12 col-sm-12">
                    <h4>Installation &amp; Service</h4>
                    <ul class="accordion-box style-two">
                        <?php foreach ($__faqRight as $__i => $__it):
                            $__active = $__i === 0; ?>
                        <li class="accordion block<?= $__active ? ' active-block' : '' ?>">
                            <div class="acc-btn<?= $__active ? ' active' : '' ?>"><div class="icon-outer"><span class="icon flaticon-arrow-down"></span></div> <?= e($__it['question']) ?></div>
                            <div class="acc-content<?= $__active ? ' current' : '' ?>">
                                <div class="content">
                                    <p><?= nl2br(e($__it['answer'])) ?></p>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- End Faq One -->
