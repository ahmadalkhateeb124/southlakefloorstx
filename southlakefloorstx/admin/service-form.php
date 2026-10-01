<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$service = null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $service = $stmt->fetch();
    if (!$service) { flash('error', 'Service not found.'); header('Location: ' . $admin_url . 'services.php'); exit; }
}

$decode = function ($json) {
    if (!$json) return [];
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
};
$existingPoints    = $service ? $decode($service['points'])    : [];
$existingAccordion = $service ? $decode($service['accordion']) : [];

[$errors, $__restore] = form_state_restore();
$form = [
    'title'             => $service['title']             ?? '',
    'slug'              => $service['slug']              ?? '',
    'short_description' => $service['short_description'] ?? '',
    'description'       => $service['description']       ?? '',
    'sort_order'        => $service['sort_order']        ?? 0,
    'meta_title'        => $service['meta_title']        ?? '',
    'meta_description'  => $service['meta_description']  ?? '',
    'meta_keywords'     => $service['meta_keywords']     ?? '',
    'price_low'         => $service['price_low']         ?? '',
    'price_high'        => $service['price_high']        ?? '',
    'price_unit'        => $service['price_unit']        ?? 'per sq ft',
    'price_note'        => $service['price_note']        ?? '',
    'materials_brands'  => $service['materials_brands']  ?? '',
    'is_published'      => isset($service['is_published']) ? (int)$service['is_published'] : 1,
];
if ($__restore) $form = array_merge($form, $__restore);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    foreach ($form as $k => $_) {
        if ($k === 'is_published') {
            $form[$k] = isset($_POST['is_published']) ? 1 : 0;
        } elseif ($k === 'sort_order') {
            $form[$k] = (int)($_POST[$k] ?? 0);
        } else {
            $form[$k] = trim((string)($_POST[$k] ?? ''));
        }
    }

    // Points repeater
    $pointsIn = (array)($_POST['points'] ?? []);
    $points = [];
    foreach ($pointsIn as $p) {
        $p = trim((string)$p);
        if ($p !== '') $points[] = $p;
    }
    $existingPoints = $points;

    // Accordion repeater
    $accNums   = (array)($_POST['accordion_number']  ?? []);
    $accTitles = (array)($_POST['accordion_title']   ?? []);
    $accBodies = (array)($_POST['accordion_content'] ?? []);
    $accordion = [];
    $n = max(count($accNums), count($accTitles), count($accBodies));
    for ($i = 0; $i < $n; $i++) {
        $t = trim((string)($accTitles[$i] ?? ''));
        $c = trim((string)($accBodies[$i] ?? ''));
        $num = trim((string)($accNums[$i] ?? ''));
        if ($t === '' && $c === '') continue;
        $accordion[] = [
            'number'  => $num !== '' ? $num : (string)(count($accordion) + 1),
            'title'   => $t,
            'content' => $c,
        ];
    }
    $existingAccordion = $accordion;

    if (!v_required($form['title'])) $errors['title'] = 'Title is required.';

    $slug = $form['slug'] !== '' ? $form['slug'] : $form['title'];
    $slug = slugify($slug);

    // Featured image (optional)
    $imgRel = $service['featured_image'] ?? null;
    $imgTh  = $service['featured_thumb'] ?? null;
    if (!empty($_FILES['featured_image']['name'])) {
        $errMsg = null;
        $res = handle_image_upload($_FILES['featured_image'], 'services', $errMsg, 1400, 500);
        if ($res) {
            if (!empty($service['featured_image'])) delete_uploaded_image($service['featured_image'], $service['featured_thumb']);
            $imgRel = $res['path']; $imgTh = $res['thumb'];
        } elseif ($errMsg) {
            $errors['featured_image'] = $errMsg;
        }
    }

    if (!$errors) {
        $slug = unique_slug($pdo, 'services', $slug, $id ?: null);
        $bind = [
            ':title'             => $form['title'],
            ':slug'              => $slug,
            ':short_description' => $form['short_description'] ?: null,
            ':description'       => $form['description'] ?: null,
            ':featured_image'    => $imgRel,
            ':featured_thumb'    => $imgTh,
            ':points'            => $points    ? json_encode($points,    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            ':accordion'         => $accordion ? json_encode($accordion, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            ':sort_order'        => $form['sort_order'],
            ':meta_title'        => $form['meta_title'] ?: null,
            ':meta_description'  => $form['meta_description'] ?: null,
            ':meta_keywords'     => $form['meta_keywords'] ?: null,
            ':price_low'         => $form['price_low']  ?: null,
            ':price_high'        => $form['price_high'] ?: null,
            ':price_unit'        => $form['price_unit'] ?: 'per sq ft',
            ':price_note'        => $form['price_note'] ?: null,
            ':materials_brands'  => $form['materials_brands'] ?: null,
            ':og_image'          => $imgRel,
            ':is_published'      => $form['is_published'],
        ];

        if ($id) {
            $bind[':id'] = $id;
            $pdo->prepare("UPDATE services SET title=:title, slug=:slug, short_description=:short_description, description=:description, featured_image=:featured_image, featured_thumb=:featured_thumb, points=:points, accordion=:accordion, sort_order=:sort_order, meta_title=:meta_title, meta_description=:meta_description, meta_keywords=:meta_keywords, price_low=:price_low, price_high=:price_high, price_unit=:price_unit, price_note=:price_note, materials_brands=:materials_brands, og_image=:og_image, is_published=:is_published WHERE id=:id")
                ->execute($bind);
        } else {
            $pdo->prepare("INSERT INTO services (title, slug, short_description, description, featured_image, featured_thumb, points, accordion, sort_order, meta_title, meta_description, meta_keywords, price_low, price_high, price_unit, price_note, materials_brands, og_image, is_published) VALUES (:title,:slug,:short_description,:description,:featured_image,:featured_thumb,:points,:accordion,:sort_order,:meta_title,:meta_description,:meta_keywords,:price_low,:price_high,:price_unit,:price_note,:materials_brands,:og_image,:is_published)")
                ->execute($bind);
            $id = (int)$pdo->lastInsertId();
        }

        flash('success', 'Service saved.');
        header('Location: ' . $admin_url . 'service-form.php?id=' . $id);
        exit;
    }

    // PRG on validation errors.
    form_state_abort($errors, $form);
}

$page_title = $id ? 'Edit Service' : 'New Service';
$active     = 'services';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <a class="btn secondary sm" href="<?= e($admin_url) ?>services.php"><i class="fa-solid fa-arrow-left"></i> All Services</a>
    <?php if ($id && !empty($service['slug'])): ?>
        <a class="btn secondary sm" target="_blank" href="<?= e($base_url) ?>services/<?= e($service['slug']) ?>"><i class="fa-solid fa-up-right-from-square"></i> View on site</a>
    <?php endif; ?>
</div>

<?php foreach ($errors as $msg): ?><div class="alert error"><?= e($msg) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="card">
        <div class="card-head"><h3>Service Details</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Title *</label>
                    <input type="text" name="title" id="s-title" data-slug-source="#s-slug" value="<?= e($form['title']) ?>" required>
                </div>
                <div class="field">
                    <label>Slug</label>
                    <input type="text" name="slug" id="s-slug" value="<?= e($form['slug']) ?>" placeholder="auto-generated from title">
                </div>
                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= e($form['sort_order']) ?>" step="1">
                    <span class="hint">Lower numbers appear first.</span>
                </div>
                <div class="field span-2">
                    <label>Short Description</label>
                    <textarea name="short_description" rows="2" placeholder="Short tagline shown in the service card / list."><?= e($form['short_description']) ?></textarea>
                </div>
                <div class="field span-2">
                    <label>Description</label>
                    <textarea name="description" rows="6" placeholder="Main paragraph shown on the service detail page."><?= e($form['description']) ?></textarea>
                </div>
                <div class="field span-2">
                    <label style="display:flex;align-items:center;gap:8px">
                        <input type="checkbox" name="is_published" value="1" <?= $form['is_published'] ? 'checked' : '' ?> style="width:auto">
                        Published (show on frontend)
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Featured Image</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label>Upload Image</label>
                    <input type="file" name="featured_image" accept="image/*">
                    <span class="hint">JPG/PNG/WEBP. Max 8MB. Shown in the service card and detail page.</span>
                </div>
                <?php if (!empty($service['featured_thumb'])): ?>
                <div class="field">
                    <label>Current</label>
                    <img src="<?= e(asset_url($service['featured_thumb'])) ?>" alt="" style="max-width:220px;border-radius:6px;border:1px solid var(--admin-border)">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3>Bullet Points</h3>
            <button type="button" class="btn sm secondary" id="add-point"><i class="fa-solid fa-plus"></i> Add point</button>
        </div>
        <div class="card-body">
            <span class="hint" style="display:block;margin-bottom:10px">Short checkmark-style list shown on the service detail page.</span>
            <div id="points-list">
                <?php $pts = $existingPoints ?: ['']; foreach ($pts as $p): ?>
                    <div class="repeater-row" style="display:flex;gap:8px;margin-bottom:8px">
                        <input type="text" name="points[]" value="<?= e($p) ?>" placeholder="e.g. Expert installation ensuring durability" style="flex:1">
                        <button type="button" class="btn sm danger rm-row" title="Remove"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3>Accordion Items</h3>
            <button type="button" class="btn sm secondary" id="add-acc"><i class="fa-solid fa-plus"></i> Add item</button>
        </div>
        <div class="card-body">
            <span class="hint" style="display:block;margin-bottom:10px">The numbered process steps shown on the detail page.</span>
            <div id="acc-list">
                <?php $items = $existingAccordion ?: [['number'=>'','title'=>'','content'=>'']]; foreach ($items as $i => $it): ?>
                    <div class="repeater-row" style="border:1px solid var(--admin-border);border-radius:8px;padding:12px;margin-bottom:10px">
                        <div class="form-grid" style="grid-template-columns:120px 1fr">
                            <div class="field">
                                <label>Number</label>
                                <input type="text" name="accordion_number[]" value="<?= e($it['number'] ?? (string)($i + 1)) ?>">
                            </div>
                            <div class="field">
                                <label>Title</label>
                                <input type="text" name="accordion_title[]" value="<?= e($it['title'] ?? '') ?>" placeholder="e.g. Repair of all types of floor damages">
                            </div>
                            <div class="field span-2">
                                <label>Content</label>
                                <textarea name="accordion_content[]" rows="3"><?= e($it['content'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;margin-top:6px">
                            <button type="button" class="btn sm danger rm-row"><i class="fa-solid fa-xmark"></i> Remove</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Pricing &amp; Brands</h3></div>
        <div class="card-body">
            <p class="hint" style="margin:-4px 0 14px">
                Optional. Shown on the public service page. Leave blank to use category-based defaults — useful if you add a new service type the system doesn't know about.
            </p>
            <div class="form-grid">
                <div class="field">
                    <label>Price (low)</label>
                    <input type="text" name="price_low" value="<?= e($form['price_low']) ?>" placeholder="$8">
                    <span class="hint">e.g. <code>$8</code> or <code>$120</code></span>
                </div>
                <div class="field">
                    <label>Price (high)</label>
                    <input type="text" name="price_high" value="<?= e($form['price_high']) ?>" placeholder="$18">
                    <span class="hint">e.g. <code>$18</code> or <code>$350</code></span>
                </div>
                <div class="field">
                    <label>Unit</label>
                    <input type="text" name="price_unit" value="<?= e($form['price_unit']) ?>" placeholder="per sq ft">
                    <span class="hint">e.g. <code>per sq ft</code>, <code>per stair</code>, <code>per area</code></span>
                </div>
                <div class="field span-2">
                    <label>Pricing note</label>
                    <textarea name="price_note" rows="3" placeholder="One short paragraph explaining what drives the price range — material grade, labor, prep, etc."><?= e($form['price_note']) ?></textarea>
                </div>
                <div class="field span-2">
                    <label>Materials &amp; brands</label>
                    <input type="text" name="materials_brands" value="<?= e($form['materials_brands']) ?>" placeholder="Shaw Floors, Mohawk, Bruce, Mannington">
                    <span class="hint">Comma-separated. Shown as chips on the public service page.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>SEO</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Meta Title</label>
                    <input type="text" name="meta_title" value="<?= e($form['meta_title']) ?>" placeholder="Leave blank to use service title">
                </div>
                <div class="field span-2">
                    <label>Meta Description</label>
                    <textarea name="meta_description" rows="3"><?= e($form['meta_description']) ?></textarea>
                </div>
                <div class="field span-2">
                    <label>Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="<?= e($form['meta_keywords']) ?>" placeholder="comma-separated">
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
        <a class="btn secondary" href="<?= e($admin_url) ?>services.php">Cancel</a>
        <button type="submit" class="btn"><i class="fa-solid fa-save"></i> Save Service</button>
    </div>
</form>

<script>
(function () {
    // ---- Points repeater ----
    var pointsList = document.getElementById('points-list');
    document.getElementById('add-point').addEventListener('click', function () {
        var row = document.createElement('div');
        row.className = 'repeater-row';
        row.style.cssText = 'display:flex;gap:8px;margin-bottom:8px';
        row.innerHTML = '<input type="text" name="points[]" placeholder="e.g. Expert installation ensuring durability" style="flex:1">' +
            '<button type="button" class="btn sm danger rm-row" title="Remove"><i class="fa-solid fa-xmark"></i></button>';
        pointsList.appendChild(row);
    });

    // ---- Accordion repeater ----
    var accList = document.getElementById('acc-list');
    document.getElementById('add-acc').addEventListener('click', function () {
        var n = accList.querySelectorAll('.repeater-row').length + 1;
        var row = document.createElement('div');
        row.className = 'repeater-row';
        row.style.cssText = 'border:1px solid var(--admin-border);border-radius:8px;padding:12px;margin-bottom:10px';
        row.innerHTML =
            '<div class="form-grid" style="grid-template-columns:120px 1fr">' +
                '<div class="field"><label>Number</label><input type="text" name="accordion_number[]" value="' + n + '"></div>' +
                '<div class="field"><label>Title</label><input type="text" name="accordion_title[]" placeholder="Step title"></div>' +
                '<div class="field span-2"><label>Content</label><textarea name="accordion_content[]" rows="3"></textarea></div>' +
            '</div>' +
            '<div style="display:flex;justify-content:flex-end;margin-top:6px">' +
                '<button type="button" class="btn sm danger rm-row"><i class="fa-solid fa-xmark"></i> Remove</button>' +
            '</div>';
        accList.appendChild(row);
    });

    // ---- Remove rows (delegated) ----
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.rm-row');
        if (!btn) return;
        var row = btn.closest('.repeater-row');
        if (row) row.remove();
    });
})();
</script>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
