<?php
$__site = rtrim($base_url ?? '/', '/');

$seo = [
    'title' => 'Countertop Slab Inventory | Granite, Quartz & Quartzite — Southlake Floors TX',

    'description' => 'Browse our in-stock countertop slab inventory in Dallas–Fort Worth TX. Granite, quartz and quartzite slabs for kitchens, vanities and commercial interiors. Free estimates across Southlake, Keller, Grapevine, Frisco, Plano & Fort Worth.',

    'keywords' => 'countertop slabs Dallas TX, granite slabs Fort Worth, quartz countertops Southlake TX, quartzite slabs DFW, countertop inventory Keller Frisco Plano, kitchen countertop fabrication Dallas',

    'og_image' => 'assets/images/inventory/calacatta-abezzo-quartz-16.webp',

    'jsonld' => [
        [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            '@id' => $__site . '/inventory#webpage',
            'url' => $__site . '/inventory',
            'name' => 'Countertop Slab Inventory — Southlake Floors TX',
            'description' => 'Current in-stock granite, quartz and quartzite countertop slabs available across Dallas–Fort Worth TX.',
            'isPartOf' => [
                '@id' => $__site . '/#website'
            ],
            'inLanguage' => 'en-US',
        ],
    ],
];

// Slabs are managed from /admin/inventory.php (table: inventory_slabs).
$slabs = [];
if (isset($pdo)) {
    try {
        $slabs = $pdo->query("SELECT name, material_type AS material, size, image
                              FROM inventory_slabs
                              WHERE is_published = 1
                              ORDER BY sort_order ASC, id ASC")->fetchAll();
    } catch (Throwable $e) { $slabs = []; }
}
$materials = array_values(array_unique(array_filter(array_column($slabs, 'material'))));
$__phone   = setting('contact_phone', '+682-306-2532');
?>
<link rel="stylesheet" href="<?= e($base_url) ?>assets/css/inventory.css?v=<?= @filemtime(__DIR__ . '/../assets/css/inventory.css') ?: 1 ?>">

<!-- Page Title -->
<section class="page-title" style="background-image:url(assets/images/background/24.jpg)">
    <div class="auto-container">
        <h1>Elegance in Stone – Marble, Granite &amp; Quartzite Perfection</h1>
        <ul class="bread-crumb clearfix">
            <li><a href="<?= e($base_url) ?>">Home</a></li>
            <li>Inventory</li>
        </ul>
    </div>
</section>
<!-- End Page Title -->

<section class="inventory-section" style="padding:90px 0 110px;background:#fff;">
  <div class="auto-container">

    <!-- HERO TEXT -->
    <div class="stone-hero">
      <h2>Premium Natural Stone Slabs —<br><em>Marble</em>, <em>Granite</em> &amp; <em>Quartzite</em></h2>
      <p>At <strong>Southlake Floors TX</strong>, we supply a broad range of natural stone slabs and engineered stone surfaces for kitchen countertops, bathroom vanities, wall cladding, flooring, and commercial interiors.</p>
      <p>Our stain-resistant, scratch-resistant, and heat-tolerant surfaces make them a top choice for homeowners, designers, and contractors. With access to over <strong>+<?= count($slabs) ?> premium stone slabs</strong>, our experts help you find the perfect surface for your project.</p>
      <div class="phone-link">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
          <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a2 2 0 012-2.18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L9.91 15a16 16 0 006 6l.61-.61a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
        </svg>
        Schedule a consultation: <a href="tel:<?= e(tel_href($__phone)) ?>"><?= e($__phone) ?></a>
      </div>
    </div>

    <!-- FEATURES STRIP -->
    <div class="features-strip mt-3">
      <div class="feat-item">
        <div class="feat-label">Material types</div>
        <div class="feat-val">Granite · Marble · Quartzite</div>
      </div>
      <div class="feat-item">
        <div class="feat-label">Inventory</div>
        <div class="feat-val">premium slabs</div>
      </div>
      <div class="feat-item">
        <div class="feat-label">Applications</div>
        <div class="feat-val">Residential &amp; Commercial</div>
      </div>
    </div>

    <!-- ══════════ INVENTORY ══════════ -->
    <div class="inv-head">
      <div>
        <span class="inv-eyebrow">In stock now</span>
        <h2>All Inventory</h2>
      </div>
      <span class="inv-count"><?= count($slabs) ?> slabs available</span>
    </div>

    <?php if (count($materials) > 1): ?>
    <div class="inv-filters" role="group" aria-label="Filter by material">
      <button type="button" class="inv-filter is-active" data-filter="all">All</button>
      <?php foreach ($materials as $m): ?>
      <button type="button" class="inv-filter" data-filter="<?= e($m) ?>"><?= e(ucfirst($m)) ?></button>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="inv-grid">
    <?php foreach ($slabs as $slab):
      $name = e($slab['name']);
      $img  = e($slab['image']);
      $material = e($slab['material']);
    ?>
      <article class="inv-card" data-material="<?= $material ?>">
        <a class="inv-media lightbox-image" href="<?= $img ?>" title="<?= $name ?> · <?= e($slab['size']) ?>">
          <img src="<?= $img ?>" alt="<?= $name ?> <?= $material ?> countertop slab available in Dallas–Fort Worth TX" loading="lazy"
               onerror="this.remove()">
          <span class="inv-material"><?= e(ucfirst($slab['material'])) ?></span>
          <span class="inv-zoom" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35M11 8v6M8 11h6"/></svg>
          </span>
        </a>
        <div class="inv-body">
          <div class="inv-title">
            <h3><?= $name ?></h3>
          </div>
          <dl class="inv-specs">
            <div><dt>Thickness</dt><dd><?= e($slab['size']) ?></dd></div>
            <div><dt>Material</dt><dd><?= e(ucfirst($slab['material'])) ?></dd></div>
          </dl>
          <a class="inv-cta" href="<?= e($base_url) ?>contact">
            Request a quote
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      </article>
    <?php endforeach; ?>
    </div>

    <div class="inv-more" hidden>
      <p class="inv-more-count" aria-live="polite"></p>
      <button type="button" class="inv-more-btn">Show more slabs</button>
    </div>
  </div>
</section>

<script>
(function () {
  var PAGE = 12;                       // slabs shown per "Show more" click
  var cards   = Array.prototype.slice.call(document.querySelectorAll('.inv-card'));
  var filters = document.querySelectorAll('.inv-filter');
  var more    = document.querySelector('.inv-more');
  var count   = document.querySelector('.inv-more-count');
  var filter  = 'all';
  var limit   = PAGE;

  function render() {
    var matches = cards.filter(function (c) { return filter === 'all' || c.dataset.material === filter; });
    cards.forEach(function (c) { c.hidden = true; });
    matches.forEach(function (c, i) { c.hidden = i >= limit; });

    var shown = Math.min(limit, matches.length);
    more.hidden = shown >= matches.length;
    count.textContent = 'Showing ' + shown + ' of ' + matches.length + ' slabs';
  }

  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filter = btn.dataset.filter;
      limit  = PAGE;
      filters.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
      render();
    });
  });

  document.querySelector('.inv-more-btn').addEventListener('click', function () {
    var firstNew = cards.filter(function (c) { return filter === 'all' || c.dataset.material === filter; })[limit];
    limit += PAGE;
    render();
    if (firstNew) firstNew.querySelector('.inv-cta').focus({ preventScroll: true });
  });

  render();
})();
</script>
