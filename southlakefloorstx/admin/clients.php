<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();
ensure_clients_table($pdo);

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare('SELECT logo_path, logo_thumb FROM clients WHERE id = :id');
        $stmt->execute([':id' => $id]);
        if ($row = $stmt->fetch()) {
            delete_uploaded_image($row['logo_path'], $row['logo_thumb']);
        }
        $pdo->prepare('DELETE FROM clients WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Client deleted.');
    }
    header('Location: ' . $admin_url . 'clients.php');
    exit;
}

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT id, name, website_url, logo_thumb, sort_order, is_published, created_at FROM clients';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE name LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY sort_order ASC, id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clients = $stmt->fetchAll();

$page_title = 'Clients';
$active     = 'clients';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <form method="get">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search by name..." style="width:280px;padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
        <button class="btn secondary sm" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        <?php if ($q !== ''): ?><a class="btn secondary sm" href="<?= e($admin_url) ?>clients.php">Reset</a><?php endif; ?>
    </form>
    <a class="btn" href="<?= e($admin_url) ?>client-form.php"><i class="fa-solid fa-plus"></i> New Client</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width:90px">Logo</th>
                    <th>Name</th>
                    <th>Website</th>
                    <th style="width:90px">Order</th>
                    <th style="width:110px">Status</th>
                    <th style="width:160px" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$clients): ?>
                    <tr><td colspan="6" class="empty-row">No clients yet. Add your first client logo.</td></tr>
                <?php else: foreach ($clients as $c): ?>
                    <tr>
                        <td>
                            <?php if ($c['logo_thumb']): ?>
                                <img class="thumb" src="<?= e(asset_url($c['logo_thumb'])) ?>" alt="<?= e($c['name']) ?>" style="max-height:40px;width:auto;background:#fff;padding:4px;border-radius:4px;border:1px solid var(--admin-border)">
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= e($admin_url) ?>client-form.php?id=<?= (int)$c['id'] ?>"><strong><?= e($c['name']) ?></strong></a>
                        </td>
                        <td>
                            <?php if (!empty($c['website_url'])): ?>
                                <a href="<?= e($c['website_url']) ?>" target="_blank" rel="noopener"><?= e(parse_url($c['website_url'], PHP_URL_HOST) ?: $c['website_url']) ?> <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:10px;margin-left:4px"></i></a>
                            <?php else: ?>
                                <span class="small">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= (int)$c['sort_order'] ?></td>
                        <td><span class="badge <?= $c['is_published'] ? 'published' : 'draft' ?>"><?= $c['is_published'] ? 'Published' : 'Draft' ?></span></td>
                        <td class="text-right actions">
                            <a class="btn sm secondary" href="<?= e($admin_url) ?>client-form.php?id=<?= (int)$c['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" style="display:inline" data-confirm="Delete this client?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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
