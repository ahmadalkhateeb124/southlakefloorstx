<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

/** Resolve which table we're editing from the request. */
function cats_table($type) {
    return $type === 'blog' ? 'blog_categories' : 'project_categories';
}
function cats_label($type) {
    return $type === 'blog' ? 'Blog' : 'Project';
}

$type = ($_GET['type'] ?? $_POST['type'] ?? 'project');
if (!in_array($type, ['project', 'blog'], true)) $type = 'project';
$table = cats_table($type);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $sort = (int)($_POST['sort_order'] ?? 0);
        $active = isset($_POST['is_active']) ? 1 : 0;
        if ($name === '') {
            flash('error', 'Name is required.');
        } else {
            $slug = slugify($slug !== '' ? $slug : $name);
            $slug = unique_slug($pdo, $table, $slug, null);
            $pdo->prepare("INSERT INTO {$table} (slug, name, sort_order, is_active) VALUES (:s, :n, :o, :a)")
                ->execute([':s' => $slug, ':n' => $name, ':o' => $sort, ':a' => $active]);
            flash('success', cats_label($type) . ' category added.');
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $sort = (int)($_POST['sort_order'] ?? 0);
        $active = isset($_POST['is_active']) ? 1 : 0;
        if ($id && $name !== '') {
            $slug = slugify($slug !== '' ? $slug : $name);
            $slug = unique_slug($pdo, $table, $slug, $id);
            $pdo->prepare("UPDATE {$table} SET slug=:s, name=:n, sort_order=:o, is_active=:a WHERE id=:id")
                ->execute([':s' => $slug, ':n' => $name, ':o' => $sort, ':a' => $active, ':id' => $id]);
            flash('success', 'Category updated.');
        } else {
            flash('error', 'Name is required.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $pdo->prepare("DELETE FROM {$table} WHERE id = :id")->execute([':id' => $id]);
            flash('success', 'Category deleted.');
        }
    }

    header('Location: ' . $admin_url . 'categories.php?type=' . urlencode($type));
    exit;
}

$rows = $pdo->query("SELECT id, slug, name, sort_order, is_active FROM {$table} ORDER BY sort_order ASC, name ASC")->fetchAll();

$page_title = 'Categories';
$active     = 'categories';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar" style="flex-wrap:wrap;gap:8px">
    <div style="display:flex;gap:6px">
        <a class="btn <?= $type === 'project' ? '' : 'secondary' ?> sm" href="<?= e($admin_url) ?>categories.php?type=project"><i class="fa-solid fa-diagram-project"></i> Project Categories</a>
        <a class="btn <?= $type === 'blog' ? '' : 'secondary' ?> sm" href="<?= e($admin_url) ?>categories.php?type=blog"><i class="fa-solid fa-newspaper"></i> Blog Categories</a>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-head"><h3>Add <?= e(cats_label($type)) ?> Category</h3></div>
        <div class="card-body">
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="<?= e($type) ?>">
                <input type="hidden" name="action" value="create">
                <div class="form-grid">
                    <div class="field span-2">
                        <label>Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Hardwood">
                    </div>
                    <div class="field">
                        <label>Slug</label>
                        <input type="text" name="slug" placeholder="auto">
                    </div>
                    <div class="field">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" value="0">
                    </div>
                    <div class="field span-2">
                        <label style="display:flex;align-items:center;gap:8px">
                            <input type="checkbox" name="is_active" value="1" checked style="width:auto">
                            Active (available in forms and on the frontend)
                        </label>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:10px">
                    <button type="submit" class="btn"><i class="fa-solid fa-plus"></i> Add Category</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3><?= e(cats_label($type)) ?> Categories</h3></div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th style="width:80px">Order</th>
                        <th style="width:90px">Active</th>
                        <th class="text-right" style="width:180px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="5" class="empty-row">No categories yet.</td></tr>
                <?php else: foreach ($rows as $r): $fid = 'cat-form-' . (int)$r['id']; ?>
                    <tr>
                        <td>
                            <form id="<?= e($fid) ?>" method="post" data-cat-form>
                                <?= csrf_field() ?>
                                <input type="hidden" name="type" value="<?= e($type) ?>">
                                <input type="hidden" name="id"   value="<?= (int)$r['id'] ?>">
                            </form>
                            <input form="<?= e($fid) ?>" type="text" name="name" value="<?= e($r['name']) ?>" required style="width:100%">
                        </td>
                        <td><input form="<?= e($fid) ?>" type="text" name="slug" value="<?= e($r['slug']) ?>" style="width:100%"></td>
                        <td><input form="<?= e($fid) ?>" type="number" name="sort_order" value="<?= (int)$r['sort_order'] ?>" style="width:70px"></td>
                        <td style="text-align:center"><input form="<?= e($fid) ?>" type="checkbox" name="is_active" value="1" <?= $r['is_active'] ? 'checked' : '' ?>></td>
                        <td class="text-right actions">
                            <button form="<?= e($fid) ?>" type="submit" name="action" value="update" class="btn sm" title="Save"><i class="fa-solid fa-save"></i></button>
                            <button form="<?= e($fid) ?>" type="submit" name="action" value="delete" class="btn sm danger" title="Delete" data-row-delete data-confirm-title="Delete category" data-confirm-message="Delete this category? This cannot be undone."><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
