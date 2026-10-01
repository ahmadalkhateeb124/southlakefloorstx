<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

$managed = [
    'privacy' => 'Privacy Policy',
    'terms'   => 'Terms of Service',
];

$slug = (string)($_GET['slug'] ?? $_POST['slug'] ?? '');
if (!isset($managed[$slug])) {
    flash('error', 'Unknown page.');
    header('Location: ' . $admin_url . 'pages.php');
    exit;
}

[$errors, $__restore] = form_state_restore();
$row = null;
try {
    $stmt = $pdo->prepare('SELECT slug, title, body, updated_at FROM site_pages WHERE slug = :s LIMIT 1');
    $stmt->execute([':s' => $slug]);
    $row = $stmt->fetch() ?: null;
} catch (Throwable $e) {
    flash('error', 'Run sql/migrations/2026_04_21_site_pages_and_faq.sql before editing pages.');
    header('Location: ' . $admin_url . 'pages.php');
    exit;
}

$form = [
    'title' => $row['title'] ?? $managed[$slug],
    'body'  => $row['body']  ?? '',
];
if ($__restore) $form = array_merge($form, $__restore);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $form['title'] = trim((string)($_POST['title'] ?? ''));
    $form['body']  = (string)($_POST['body'] ?? '');

    if (!v_required($form['title'])) $errors['title'] = 'Title is required.';
    if (!v_required(strip_tags($form['body']))) $errors['body'] = 'Body is required.';

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO site_pages (slug, title, body) VALUES (:s, :t, :b)
             ON DUPLICATE KEY UPDATE title = VALUES(title), body = VALUES(body)'
        );
        $stmt->execute([':s' => $slug, ':t' => $form['title'], ':b' => $form['body']]);
        flash('success', $managed[$slug] . ' saved.');
        header('Location: ' . $admin_url . 'page-form.php?slug=' . urlencode($slug));
        exit;
    }

    form_state_abort($errors, $form);
}

$page_title = 'Edit ' . $managed[$slug];
$active     = 'pages';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <a class="btn secondary sm" href="<?= e($admin_url) ?>pages.php"><i class="fa-solid fa-arrow-left"></i> Back to Pages</a>
    <a class="btn secondary sm" href="<?= e($base_url) ?><?= e($slug) ?>" target="_blank"><i class="fa-solid fa-eye"></i> View on site</a>
</div>

<form method="post" class="card">
    <?= csrf_field() ?>
    <input type="hidden" name="slug" value="<?= e($slug) ?>">
    <div class="card-head"><h3><?= e($managed[$slug]) ?></h3></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="field span-2 <?= isset($errors['title']) ? 'has-error' : '' ?>">
                <label>Title *</label>
                <input type="text" name="title" value="<?= e($form['title']) ?>" required>
                <?php if (isset($errors['title'])): ?><div class="field-error"><?= e($errors['title']) ?></div><?php endif; ?>
            </div>
            <div class="field span-2 <?= isset($errors['body']) ? 'has-error' : '' ?>">
                <label>Body (HTML allowed)</label>
                <textarea name="body" rows="18" style="font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px"><?= e($form['body']) ?></textarea>
                <div class="small" style="margin-top:4px;color:var(--admin-muted)">You can use &lt;p&gt;, &lt;h4&gt;, &lt;ul&gt;/&lt;li&gt;, &lt;strong&gt;, &lt;a href&gt;, &lt;em&gt;, etc.</div>
                <?php if (isset($errors['body'])): ?><div class="field-error"><?= e($errors['body']) ?></div><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card-body" style="border-top:1px solid var(--admin-border);display:flex;justify-content:flex-end;gap:8px">
        <a class="btn secondary" href="<?= e($admin_url) ?>pages.php">Cancel</a>
        <button type="submit" class="btn"><i class="fa-solid fa-save"></i> Save Changes</button>
    </div>
</form>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
