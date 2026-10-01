<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

$categories = $pdo->query("SELECT slug, name FROM project_categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC")->fetchAll();
$categorySlugs = array_column($categories, 'slug');
if (!$categorySlugs) {
    // Fallback so the form still works if admin deletes all categories.
    $categories = [['slug' => 'hardwood', 'name' => 'Hardwood']];
    $categorySlugs = ['hardwood'];
}

$id = (int)($_GET['id'] ?? 0);
$project = null;
$images  = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $project = $stmt->fetch();
    if (!$project) { flash('error', 'Project not found.'); header('Location: ' . $admin_url . 'projects.php'); exit; }
    $stmt = $pdo->prepare('SELECT * FROM project_images WHERE project_id = :id ORDER BY sort_order, id');
    $stmt->execute([':id' => $id]);
    $images = $stmt->fetchAll();
}

[$errors, $__restore] = form_state_restore();
$form = [
    'title'            => $project['title']            ?? '',
    'slug'             => $project['slug']             ?? '',
    'description'      => $project['description']      ?? '',
    'location'         => $project['location']         ?? '',
    'category'         => $project['category']         ?? ($categorySlugs[0] ?? 'hardwood'),
    'project_date'     => $project['project_date']     ?? date('Y-m-d'),
    'meta_title'       => $project['meta_title']       ?? '',
    'meta_description' => $project['meta_description'] ?? '',
    'meta_keywords'    => $project['meta_keywords']    ?? '',
    'is_published'     => isset($project['is_published']) ? (int)$project['is_published'] : 1,
];
if ($__restore) $form = array_merge($form, $__restore);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    foreach ($form as $k => $_) {
        if ($k === 'is_published') {
            $form[$k] = isset($_POST['is_published']) ? 1 : 0;
        } else {
            $form[$k] = trim((string)($_POST[$k] ?? ''));
        }
    }

    // Handle image deletions
    $deleteIds = array_filter(array_map('intval', (array)($_POST['delete_images'] ?? [])));
    if ($id && $deleteIds) {
        $in = implode(',', array_fill(0, count($deleteIds), '?'));
        $sel = $pdo->prepare("SELECT id, image_path, thumb_path FROM project_images WHERE project_id = ? AND id IN ($in)");
        $sel->execute(array_merge([$id], $deleteIds));
        foreach ($sel->fetchAll() as $img) {
            delete_uploaded_image($img['image_path'], $img['thumb_path']);
        }
        $del = $pdo->prepare("DELETE FROM project_images WHERE project_id = ? AND id IN ($in)");
        $del->execute(array_merge([$id], $deleteIds));
    }

    // Validate
    if (!v_required($form['title']))                    $errors['title']    = 'Title is required.';
    if (!in_array($form['category'], $categorySlugs, true)) $errors['category'] = 'Invalid category.';
    if ($form['project_date'] && !v_date($form['project_date'])) $errors['project_date'] = 'Invalid date.';

    // Slug
    $slug = $form['slug'] !== '' ? $form['slug'] : $form['title'];
    $slug = slugify($slug);

    // Cover image (optional)
    $coverRel = $project['cover_image'] ?? null;
    $coverTh  = $project['cover_thumb'] ?? null;
    if (!empty($_FILES['cover_image']['name'])) {
        $errMsg = null;
        $res = handle_image_upload($_FILES['cover_image'], 'projects', $errMsg, 1600, 600);
        if ($res) {
            // Remove old file if it was managed.
            if (!empty($project['cover_image'])) delete_uploaded_image($project['cover_image'], $project['cover_thumb']);
            $coverRel = $res['path']; $coverTh = $res['thumb'];
        } elseif ($errMsg) {
            $errors['cover_image'] = $errMsg;
        }
    }

    // Before / After images (optional pair — both must be set for the slider to render)
    $beforeRel = $project['before_image'] ?? null;
    $afterRel  = $project['after_image']  ?? null;
    foreach (['before_image' => &$beforeRel, 'after_image' => &$afterRel] as $field => &$cur) {
        if (!empty($_FILES[$field]['name'])) {
            $errMsg = null;
            $res = handle_image_upload($_FILES[$field], 'projects', $errMsg, 1600, 600);
            if ($res) {
                if (!empty($project[$field])) delete_uploaded_image($project[$field]);
                $cur = $res['path'];
            } elseif ($errMsg) {
                $errors[$field] = $errMsg;
            }
        }
    }
    unset($cur);

    if (!$errors) {
        $slug = unique_slug($pdo, 'projects', $slug, $id ?: null);
        $bind = [
            ':title'            => $form['title'],
            ':slug'             => $slug,
            ':description'      => $form['description'],
            ':location'         => $form['location'],
            ':category'         => $form['category'],
            ':project_date'     => $form['project_date'] ?: null,
            ':cover_image'      => $coverRel,
            ':cover_thumb'      => $coverTh,
            ':before_image'     => $beforeRel,
            ':after_image'      => $afterRel,
            ':meta_title'       => $form['meta_title'] ?: null,
            ':meta_description' => $form['meta_description'] ?: null,
            ':meta_keywords'    => $form['meta_keywords'] ?: null,
            ':og_image'         => $coverRel,
            ':is_published'     => $form['is_published'],
        ];

        if ($id) {
            $bind[':id'] = $id;
            $pdo->prepare("UPDATE projects SET title=:title, slug=:slug, description=:description, location=:location, category=:category, project_date=:project_date, cover_image=:cover_image, cover_thumb=:cover_thumb, before_image=:before_image, after_image=:after_image, meta_title=:meta_title, meta_description=:meta_description, meta_keywords=:meta_keywords, og_image=:og_image, is_published=:is_published WHERE id=:id")
                ->execute($bind);
        } else {
            $pdo->prepare("INSERT INTO projects (title, slug, description, location, category, project_date, cover_image, cover_thumb, before_image, after_image, meta_title, meta_description, meta_keywords, og_image, is_published) VALUES (:title,:slug,:description,:location,:category,:project_date,:cover_image,:cover_thumb,:before_image,:after_image,:meta_title,:meta_description,:meta_keywords,:og_image,:is_published)")
                ->execute($bind);
            $id = (int)$pdo->lastInsertId();
        }

        // Handle extra gallery uploads
        if (!empty($_FILES['gallery']['name']) && is_array($_FILES['gallery']['name'])) {
            $count = count($_FILES['gallery']['name']);
            $ins = $pdo->prepare('INSERT INTO project_images (project_id, image_path, thumb_path, sort_order) VALUES (:pid, :p, :t, :o)');
            $startOrder = (int)$pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM project_images WHERE project_id = {$id}")->fetchColumn();
            for ($i = 0; $i < $count; $i++) {
                if ($_FILES['gallery']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                $file = [
                    'name'     => $_FILES['gallery']['name'][$i],
                    'type'     => $_FILES['gallery']['type'][$i],
                    'tmp_name' => $_FILES['gallery']['tmp_name'][$i],
                    'error'    => $_FILES['gallery']['error'][$i],
                    'size'     => $_FILES['gallery']['size'][$i],
                ];
                $errMsg = null;
                $res = handle_image_upload($file, 'projects', $errMsg);
                if ($res) {
                    $ins->execute([
                        ':pid' => $id,
                        ':p'   => $res['path'],
                        ':t'   => $res['thumb'],
                        ':o'   => ++$startOrder,
                    ]);
                }
            }
        }

        flash('success', 'Project saved.');
        header('Location: ' . $admin_url . 'project-form.php?id=' . $id);
        exit;
    }

    // PRG on validation errors.
    form_state_abort($errors, $form);
}

$page_title = $id ? 'Edit Project' : 'New Project';
$active     = 'projects';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <a class="btn secondary sm" href="<?= e($admin_url) ?>projects.php"><i class="fa-solid fa-arrow-left"></i> All Projects</a>
    <?php if ($id): ?>
        <a class="btn secondary sm" target="_blank" href="<?= e($base_url) ?>projects/<?= e($project['slug']) ?>"><i class="fa-solid fa-up-right-from-square"></i> View on site</a>
    <?php endif; ?>
</div>

<?php foreach ($errors as $msg): ?><div class="alert error"><?= e($msg) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="card">
        <div class="card-head"><h3>Project Details</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Title *</label>
                    <input type="text" name="title" id="p-title" data-slug-source="#p-slug" value="<?= e($form['title']) ?>" required>
                </div>
                <div class="field">
                    <label>Slug</label>
                    <input type="text" name="slug" id="p-slug" value="<?= e($form['slug']) ?>" placeholder="auto-generated from title">
                </div>
                <div class="field">
                    <label>Category *</label>
                    <select name="category">
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c['slug']) ?>" <?= $form['category'] === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="hint">Manage categories in <a href="<?= e($admin_url) ?>categories.php?type=project">Categories</a>.</span>
                </div>
                <div class="field">
                    <label>Location</label>
                    <input type="text" name="location" value="<?= e($form['location']) ?>" placeholder="e.g. Dallas, TX">
                </div>
                <div class="field">
                    <label>Project Date</label>
                    <input type="date" name="project_date" value="<?= e($form['project_date']) ?>">
                </div>
                <div class="field span-2">
                    <label>Description</label>
                    <textarea name="description" rows="6"><?= e($form['description']) ?></textarea>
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
        <div class="card-head"><h3>Cover Image</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label>Upload New Cover</label>
                    <input type="file" name="cover_image" accept="image/*">
                    <span class="hint">JPG, PNG, WEBP, GIF. Max 8MB. Large images will be resized to 1600px.</span>
                </div>
                <?php if (!empty($project['cover_thumb'])): ?>
                <div class="field">
                    <label>Current</label>
                    <img src="<?= e(asset_url($project['cover_thumb'])) ?>" alt="" style="max-width:200px;border-radius:6px;border:1px solid var(--admin-border)">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Before / After Slider</h3></div>
        <div class="card-body">
            <p class="hint" style="margin:-4px 0 14px">
                Optional. Upload <strong>both</strong> a before and after photo of the same room/angle and the public project page will render an interactive draggable slider. Skip if you don't have a clean before shot.
            </p>
            <div class="form-grid">
                <div class="field">
                    <label>Before image</label>
                    <input type="file" name="before_image" accept="image/*">
                    <span class="hint">Same camera angle as the after photo.</span>
                </div>
                <div class="field">
                    <label>After image</label>
                    <input type="file" name="after_image" accept="image/*">
                    <span class="hint">Final installed result.</span>
                </div>
                <?php if (!empty($project['before_image'])): ?>
                <div class="field">
                    <label>Current "before"</label>
                    <img src="<?= e(asset_url($project['before_image'])) ?>" alt="" style="max-width:200px;border-radius:6px;border:1px solid var(--admin-border)">
                </div>
                <?php endif; ?>
                <?php if (!empty($project['after_image'])): ?>
                <div class="field">
                    <label>Current "after"</label>
                    <img src="<?= e(asset_url($project['after_image'])) ?>" alt="" style="max-width:200px;border-radius:6px;border:1px solid var(--admin-border)">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Gallery Images</h3></div>
        <div class="card-body">
            <div class="field" style="margin-bottom:16px">
                <label>Add More Images</label>
                <input type="file" name="gallery[]" accept="image/*" multiple>
                <span class="hint">You can select multiple images at once.</span>
            </div>

            <?php if ($images): ?>
                <label style="font-size:12.5px;font-weight:600;color:var(--admin-ink-soft);text-transform:uppercase;letter-spacing:.5px">Existing Images</label>
                <div class="image-grid" style="margin-top:8px">
                    <?php foreach ($images as $img): ?>
                        <div class="tile">
                            <img src="<?= e(asset_url($img['thumb_path'] ?: $img['image_path'])) ?>" alt="">
                            <label class="rm" style="background:rgba(28,13,0,.82);cursor:pointer;display:grid;place-items:center" title="Mark for deletion">
                                <input type="checkbox" name="delete_images[]" value="<?= (int)$img['id'] ?>" style="display:none">
                                <span>×</span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="small mt-2">Tip: click the × on an image to mark it for deletion, then Save.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>SEO</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Meta Title</label>
                    <input type="text" name="meta_title" value="<?= e($form['meta_title']) ?>" placeholder="Leave blank to use project title">
                </div>
                <div class="field span-2">
                    <label>Meta Description</label>
                    <textarea name="meta_description" rows="3"><?= e($form['meta_description']) ?></textarea>
                </div>
                <div class="field span-2">
                    <label>Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="<?= e($form['meta_keywords']) ?>" placeholder="comma-separated keywords">
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
        <a class="btn secondary" href="<?= e($admin_url) ?>projects.php">Cancel</a>
        <button type="submit" class="btn"><i class="fa-solid fa-save"></i> Save Project</button>
    </div>
</form>

<script>
// Clicking an existing-image tile toggles its delete checkbox + visual state.
document.querySelectorAll('.image-grid .tile .rm').forEach(function (label) {
    label.addEventListener('click', function (e) {
        var cb = label.querySelector('input[type=checkbox]');
        // Allow native click to flip the checkbox; then toggle opacity on parent.
        setTimeout(function () {
            label.parentElement.style.opacity = cb.checked ? .35 : 1;
        }, 0);
    });
});
</script>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
