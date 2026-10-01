<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare('SELECT image, image_thumb FROM inventory_slabs WHERE id = :id');
        $stmt->execute([':id' => $id]);
        if ($row = $stmt->fetch()) {
            delete_uploaded_image($row['image'], $row['image_thumb']);
        }
        $pdo->prepare('DELETE FROM inventory_slabs WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Slab deleted.');
    }
    header('Location: ' . $admin_url . 'inventory.php');
    exit;
}

$q   = trim($_GET['q'] ?? '');
$mat = trim($_GET['material'] ?? '');
$sql = 'SELECT id, name, material_type, size, image_thumb, sort_order, is_published FROM inventory_slabs WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND name LIKE :q';
    $params[':q'] = '%' . $q . '%';
}
if ($mat !== '') {
    $sql .= ' AND material_type = :m';
    $params[':m'] = $mat;
}
$sql .= ' ORDER BY sort_order ASC, id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$slabs = $stmt->fetchAll();

$page_title = 'Inventory';
$active     = 'inventory';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <form method="get">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search by name..." style="width:240px;padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
        <select name="material" style="padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
            <option value="">All materials</option>
            <?php foreach (INVENTORY_MATERIALS as $m): ?>
                <option value="<?= e($m) ?>" <?= $mat === $m ? 'selected' : '' ?>><?= e(ucfirst($m)) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn secondary sm" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        <?php if ($q !== '' || $mat !== ''): ?><a class="btn secondary sm" href="<?= e($admin_url) ?>inventory.php">Reset</a><?php endif; ?>
    </form>
    <a class="btn" href="<?= e($admin_url) ?>inventory-form.php"><i class="fa-solid fa-plus"></i> New Slab</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th style="width:120px">Image</th>
                    <th>Name</th>
                    <th style="width:120px">Material</th>
                    <th style="width:100px">Thickness</th>
                    <th style="width:80px">Order</th>
                    <th style="width:110px">Status</th>
                    <th style="width:140px" class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$slabs): ?>
                    <tr><td colspan="8" class="empty-row">No slabs yet. Add your first slab.</td></tr>
                <?php else: foreach ($slabs as $s): ?>
                    <tr>
                        <td>
                            <?php if ($s['image_thumb']): ?>
                                <img class="thumb" src="<?= e(asset_url($s['image_thumb'])) ?>" alt="<?= e($s['name']) ?>" style="width:100px;height:46px;object-fit:cover;border-radius:4px;border:1px solid var(--admin-border)">
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= e($admin_url) ?>inventory-form.php?id=<?= (int)$s['id'] ?>"><strong><?= e($s['name']) ?></strong></a>
                        </td>
                        <td><?= e(ucfirst($s['material_type'])) ?></td>
                        <td><?= e($s['size']) ?></td>
                        <td><?= (int)$s['sort_order'] ?></td>
                        <td><span class="badge <?= $s['is_published'] ? 'published' : 'draft' ?>"><?= $s['is_published'] ? 'Published' : 'Draft' ?></span></td>
                        <td class="text-right actions">
                            <a class="btn sm secondary" href="<?= e($admin_url) ?>inventory-form.php?id=<?= (int)$s['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                            <form method="post" style="display:inline" data-confirm="Delete this slab?">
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
