<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        // Fetch images to remove from disk.
        $stmt = $pdo->prepare('SELECT image_path, thumb_path FROM project_images WHERE project_id = :id');
        $stmt->execute([':id' => $id]);
        foreach ($stmt->fetchAll() as $img) {
            delete_uploaded_image($img['image_path'], $img['thumb_path']);
        }
        // Fetch cover
        $stmt2 = $pdo->prepare('SELECT cover_image, cover_thumb FROM projects WHERE id = :id');
        $stmt2->execute([':id' => $id]);
        if ($row = $stmt2->fetch()) {
            delete_uploaded_image($row['cover_image'], $row['cover_thumb']);
        }
        $pdo->prepare('DELETE FROM projects WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Project deleted.');
    }
    header('Location: ' . $admin_url . 'projects.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT id, title, slug, category, location, project_date, cover_thumb, is_published, created_at FROM projects';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE title LIKE :q OR location LIKE :q OR category LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY COALESCE(project_date, created_at) DESC, id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$projects = $stmt->fetchAll();

$page_title = 'Projects';
$active     = 'projects';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <form method="get">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search title, location, category..." style="width:280px;padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
        <button class="btn secondary sm" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        <?php if ($q !== ''): ?><a class="btn secondary sm" href="<?= e($admin_url) ?>projects.php">Reset</a><?php endif; ?>
    </form>
    <a class="btn" href="<?= e($admin_url) ?>project-form.php"><i class="fa-solid fa-plus"></i> New Project</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width:70px"></th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th style="width:160px" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$projects): ?>
                    <tr><td colspan="7" class="empty-row">No projects found.</td></tr>
                <?php else: foreach ($projects as $p): ?>
                    <tr>
                        <td><?php if ($p['cover_thumb']): ?><img class="thumb" src="<?= e(asset_url($p['cover_thumb'])) ?>" alt=""><?php endif; ?></td>
                        <td>
                            <a href="<?= e($admin_url) ?>project-form.php?id=<?= (int)$p['id'] ?>"><strong><?= e($p['title']) ?></strong></a>
                            <div class="small">/<?= e($p['slug']) ?></div>
                        </td>
                        <td><?= e(ucfirst($p['category'])) ?></td>
                        <td><?= e($p['location']) ?></td>
                        <td><?= e(pretty_date($p['project_date'])) ?></td>
                        <td><span class="badge <?= $p['is_published'] ? 'published' : 'draft' ?>"><?= $p['is_published'] ? 'Published' : 'Draft' ?></span></td>
                        <td class="text-right actions">
                            <a class="btn sm secondary" href="<?= e($base_url) ?>projects/<?= e($p['slug']) ?>" target="_blank" title="View on site"><i class="fa-solid fa-eye"></i></a>
                            <a class="btn sm secondary" href="<?= e($admin_url) ?>project-form.php?id=<?= (int)$p['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" style="display:inline" data-confirm="Delete this project and all its images?">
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
