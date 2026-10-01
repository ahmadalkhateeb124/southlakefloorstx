<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare('SELECT featured_image, featured_thumb FROM blog_posts WHERE id = :id');
        $stmt->execute([':id' => $id]);
        if ($row = $stmt->fetch()) {
            delete_uploaded_image($row['featured_image'], $row['featured_thumb']);
        }
        $pdo->prepare('DELETE FROM blog_posts WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Post deleted.');
    }
    header('Location: ' . $admin_url . 'blog.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT id, title, slug, author, category, post_date, featured_thumb, is_published FROM blog_posts';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE title LIKE :q OR author LIKE :q OR category LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY post_date DESC, id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

$page_title = 'Blog Posts';
$active     = 'blog';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <form method="get">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search title, author..." style="width:260px;padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
        <button class="btn secondary sm" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        <?php if ($q !== ''): ?><a class="btn secondary sm" href="<?= e($admin_url) ?>blog.php">Reset</a><?php endif; ?>
    </form>
    <a class="btn" href="<?= e($admin_url) ?>blog-form.php"><i class="fa-solid fa-plus"></i> New Post</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th style="width:70px"></th><th>Title</th><th>Author</th><th>Category</th><th>Date</th><th>Status</th><th class="text-right" style="width:160px">Actions</th></tr>
            </thead>
            <tbody>
                <?php if (!$posts): ?>
                    <tr><td colspan="7" class="empty-row">No blog posts yet.</td></tr>
                <?php else: foreach ($posts as $p): ?>
                    <tr>
                        <td><?php if ($p['featured_thumb']): ?><img class="thumb" src="<?= e(asset_url($p['featured_thumb'])) ?>" alt=""><?php endif; ?></td>
                        <td>
                            <a href="<?= e($admin_url) ?>blog-form.php?id=<?= (int)$p['id'] ?>"><strong><?= e($p['title']) ?></strong></a>
                            <div class="small">/<?= e($p['slug']) ?></div>
                        </td>
                        <td><?= e($p['author']) ?></td>
                        <td><?= e($p['category']) ?></td>
                        <td><?= e(pretty_date($p['post_date'])) ?></td>
                        <td><span class="badge <?= $p['is_published'] ? 'published' : 'draft' ?>"><?= $p['is_published'] ? 'Published' : 'Draft' ?></span></td>
                        <td class="text-right actions">
                            <a class="btn sm secondary" href="<?= e($base_url) ?>blog/<?= e($p['slug']) ?>" target="_blank" title="View on site"><i class="fa-solid fa-eye"></i></a>
                            <a class="btn sm secondary" href="<?= e($admin_url) ?>blog-form.php?id=<?= (int)$p['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" style="display:inline" data-confirm="Delete this blog post?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button class="btn sm danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
