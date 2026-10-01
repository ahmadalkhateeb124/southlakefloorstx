
<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

$categories = $pdo->query("SELECT slug, name FROM blog_categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC")->fetchAll();
if (!$categories) {
    // Fallback so the form still works if admin deletes all categories.
    $categories = [['slug' => 'flooring', 'name' => 'Flooring']];
}

$id = (int)($_GET['id'] ?? 0);
$post = null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $post = $stmt->fetch();
    if (!$post) { flash('error', 'Post not found.'); header('Location: ' . $admin_url . 'blog.php'); exit; }
}

$me = admin_user();
[$errors, $__restore] = form_state_restore();
$form = [
    'title'            => $post['title']            ?? '',
    'slug'             => $post['slug']             ?? '',
    'excerpt'          => $post['excerpt']          ?? '',
    'content'          => $post['content']          ?? '',
    'author'           => $post['author']           ?? ($me['name'] ?? 'Admin'),
    'category'         => $post['category']         ?? ($categories[0]['name'] ?? 'Flooring'),
    'tags'             => $post['tags']             ?? '',
    'post_date'        => $post['post_date']        ?? date('Y-m-d'),
    'meta_title'       => $post['meta_title']       ?? '',
    'meta_description' => $post['meta_description'] ?? '',
    'meta_keywords'    => $post['meta_keywords']    ?? '',
    'is_published'     => isset($post['is_published']) ? (int)$post['is_published'] : 1,
];
if ($__restore) $form = array_merge($form, $__restore);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    foreach ($form as $k => $_) {
        if ($k === 'is_published') {
            $form[$k] = isset($_POST['is_published']) ? 1 : 0;
        } else {
            $form[$k] = (string)($_POST[$k] ?? '');
        }
    }

    if (!v_required($form['title']))       $errors['title']     = 'Title is required.';
    if (!v_required(strip_tags($form['content']))) $errors['content'] = 'Content is required.';
    if (!v_required($form['author']))      $errors['author']    = 'Author is required.';
    if ($form['post_date'] && !v_date($form['post_date'])) $errors['post_date'] = 'Invalid date.';

    $slug = $form['slug'] !== '' ? $form['slug'] : $form['title'];
    $slug = slugify($slug);

    $imgRel = $post['featured_image'] ?? null;
    $imgTh  = $post['featured_thumb'] ?? null;
    if (!empty($_FILES['featured_image']['name'])) {
        $errMsg = null;
        $res = handle_image_upload($_FILES['featured_image'], 'blog', $errMsg, 1400, 500);
        if ($res) {
            if (!empty($post['featured_image'])) delete_uploaded_image($post['featured_image'], $post['featured_thumb']);
            $imgRel = $res['path']; $imgTh = $res['thumb'];
        } elseif ($errMsg) {
            $errors['featured_image'] = $errMsg;
        }
    }

    if (!$errors) {
        $slug = unique_slug($pdo, 'blog_posts', $slug, $id ?: null);

        $bind = [
            ':title'            => $form['title'],
            ':slug'             => $slug,
            ':excerpt'          => $form['excerpt'] ?: excerpt_of($form['content'], 160),
            ':content'          => $form['content'],
            ':featured_image'   => $imgRel,
            ':featured_thumb'   => $imgTh,
            ':author'           => $form['author'],
            ':category'         => $form['category'] ?: 'Flooring',
            ':tags'             => $form['tags'] ?: null,
            ':post_date'        => $form['post_date'] ?: date('Y-m-d'),
            ':meta_title'       => $form['meta_title']       ?: null,
            ':meta_description' => $form['meta_description'] ?: null,
            ':meta_keywords'    => $form['meta_keywords']    ?: null,
            ':og_image'         => $imgRel,
            ':is_published'     => $form['is_published'],
        ];

        if ($id) {
            $bind[':id'] = $id;
            $pdo->prepare("UPDATE blog_posts SET title=:title, slug=:slug, excerpt=:excerpt, content=:content, featured_image=:featured_image, featured_thumb=:featured_thumb, author=:author, category=:category, tags=:tags, post_date=:post_date, meta_title=:meta_title, meta_description=:meta_description, meta_keywords=:meta_keywords, og_image=:og_image, is_published=:is_published WHERE id=:id")
                ->execute($bind);
        } else {
            $pdo->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, featured_image, featured_thumb, author, category, tags, post_date, meta_title, meta_description, meta_keywords, og_image, is_published) VALUES (:title,:slug,:excerpt,:content,:featured_image,:featured_thumb,:author,:category,:tags,:post_date,:meta_title,:meta_description,:meta_keywords,:og_image,:is_published)")
                ->execute($bind);
            $id = (int)$pdo->lastInsertId();
        }

        flash('success', 'Post saved.');
        header('Location: ' . $admin_url . 'blog-form.php?id=' . $id);
        exit;
    }

    // Validation failed — stash state and 303 back to self (no "resubmit form" warning).
    form_state_abort($errors, $form);
}

$page_title = $id ? 'Edit Blog Post' : 'New Blog Post';
$active     = 'blog';
$include_tinymce = true;
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <a class="btn secondary sm" href="<?= e($admin_url) ?>blog.php"><i class="fa-solid fa-arrow-left"></i> All Posts</a>
    <?php if ($id): ?>
        <a class="btn secondary sm" target="_blank" href="<?= e($base_url) ?>blog/<?= e($post['slug']) ?>"><i class="fa-solid fa-up-right-from-square"></i> View on site</a>
    <?php endif; ?>
</div>

<?php foreach ($errors as $msg): ?><div class="alert error"><?= e($msg) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="card">
        <div class="card-head"><h3>Post Details</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Title *</label>
                    <input type="text" name="title" id="b-title" data-slug-source="#b-slug" value="<?= e($form['title']) ?>" required>
                </div>
                <div class="field">
                    <label>Slug</label>
                    <input type="text" name="slug" id="b-slug" value="<?= e($form['slug']) ?>" placeholder="auto-generated">
                </div>
                <div class="field">
                    <label>Author *</label>
                    <input type="text" name="author" value="<?= e($form['author']) ?>" required>
                </div>
                <div class="field">
                    <label>Post Date *</label>
                    <input type="date" name="post_date" value="<?= e($form['post_date']) ?>" required>
                </div>
                <div class="field">
                    <label>Category *</label>
                    <select name="category" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c['name']) ?>" <?= strcasecmp($form['category'], $c['name']) === 0 ? 'selected' : '' ?>>
                                <?= e($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="hint">Manage categories in <a href="<?= e($admin_url) ?>categories.php?type=blog">Categories → Blog</a>.</span>
                </div>
                <div class="field">
                    <label>Tags</label>
                    <input type="text" name="tags" value="<?= e($form['tags']) ?>" placeholder="e.g. Hardwood, Kitchen, White Oak">
                    <span class="hint">Comma-separated. Shown as clickable chips on the post page.</span>
                </div>
                <div class="field span-2">
                    <label>Excerpt</label>
                    <textarea name="excerpt" rows="3" placeholder="Optional short summary. Auto-generated from content if left empty."><?= e($form['excerpt']) ?></textarea>
                </div>
                <div class="field span-2">
                    <label>Content *</label>
                    <textarea name="content" class="rich" rows="14"><?= e($form['content']) ?></textarea>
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
                    <span class="hint">Recommended: landscape, 1400×800px. Auto-resized.</span>
                </div>
                <?php if (!empty($post['featured_thumb'])): ?>
                <div class="field">
                    <label>Current</label>
                    <img src="<?= e(asset_url($post['featured_thumb'])) ?>" alt="" style="max-width:220px;border-radius:6px;border:1px solid var(--admin-border)">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>SEO</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Meta Title</label>
                    <input type="text" name="meta_title" value="<?= e($form['meta_title']) ?>" placeholder="Leave blank to use post title">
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
        <a class="btn secondary" href="<?= e($admin_url) ?>blog.php">Cancel</a>
        <button type="submit" class="btn"><i class="fa-solid fa-save"></i> Save Post</button>
    </div>
</form>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
