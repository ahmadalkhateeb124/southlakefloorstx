<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare('SELECT featured_image, featured_thumb FROM services WHERE id = :id');
        $stmt->execute([':id' => $id]);
        if ($row = $stmt->fetch()) {
            delete_uploaded_image($row['featured_image'], $row['featured_thumb']);
        }
        $pdo->prepare('DELETE FROM services WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Service deleted.');
    }
    header('Location: ' . $admin_url . 'services.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT id, title, slug, short_description, featured_thumb, sort_order, is_published FROM services';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE title LIKE :q OR short_description LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY sort_order ASC, id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll();

$page_title = 'Services';
$active     = 'services';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <form method="get">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search title, description..." style="width:260px;padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
        <button class="btn secondary sm" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        <?php if ($q !== ''): ?><a class="btn secondary sm" href="<?= e($admin_url) ?>services.php">Reset</a><?php endif; ?>
    </form>
    <a class="btn" href="<?= e($admin_url) ?>service-form.php"><i class="fa-solid fa-plus"></i> New Service</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width:70px"></th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th style="width:90px">Order</th>
                    <th>Status</th>
                    <th class="text-right" style="width:180px">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$services): ?>
                    <tr><td colspan="6" class="empty-row">No services yet. Create your first service.</td></tr>
                <?php else: foreach ($services as $s): ?>
                    <tr>
                        <td><?php if ($s['featured_thumb']): ?><img class="thumb" src="<?= e(asset_url($s['featured_thumb'])) ?>" alt=""><?php endif; ?></td>
                        <td>
                            <a href="<?= e($admin_url) ?>service-form.php?id=<?= (int)$s['id'] ?>"><strong><?= e($s['title']) ?></strong></a>
                            <?php if ($s['short_description']): ?><div class="small"><?= e(mb_strimwidth($s['short_description'], 0, 90, '…')) ?></div><?php endif; ?>
                        </td>
                        <td><span class="small">/<?= e($s['slug']) ?></span></td>
                        <td><?= (int)$s['sort_order'] ?></td>
                        <td><span class="badge <?= $s['is_published'] ? 'published' : 'draft' ?>"><?= $s['is_published'] ? 'Published' : 'Draft' ?></span></td>
                        <td class="text-right actions">
                            <a class="btn sm secondary" href="<?= e($base_url) ?>services/<?= e($s['slug']) ?>" target="_blank" title="View on site"><i class="fa-solid fa-eye"></i></a>
                            <a class="btn sm secondary" href="<?= e($admin_url) ?>service-form.php?id=<?= (int)$s['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" style="display:inline" data-confirm="Delete this service?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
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
