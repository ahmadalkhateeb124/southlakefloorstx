<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$slab = null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM inventory_slabs WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $slab = $stmt->fetch();
    if (!$slab) { flash('error', 'Slab not found.'); header('Location: ' . $admin_url . 'inventory.php'); exit; }
}

[$errors, $__restore] = form_state_restore();
$form = [
    'name'          => $slab['name']          ?? '',
    'material_type' => $slab['material_type'] ?? 'quartz',
    'size'          => $slab['size']          ?? '3 CM',
    'sort_order'    => $slab['sort_order']    ?? 0,
    'is_published'  => isset($slab['is_published']) ? (int)$slab['is_published'] : 1,
];
if ($__restore) $form = array_merge($form, $__restore);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $form['name']          = trim((string)($_POST['name'] ?? ''));
    $form['material_type'] = trim((string)($_POST['material_type'] ?? ''));
    $form['size']          = trim((string)($_POST['size'] ?? ''));
    $form['sort_order']    = (int)($_POST['sort_order'] ?? 0);
    $form['is_published']  = isset($_POST['is_published']) ? 1 : 0;

    if (!v_required($form['name']))  $errors['name'] = 'Slab name is required.';
    if (!v_max($form['name'], 200))  $errors['name'] = 'Name is too long (max 200 characters).';
    if (!in_array($form['material_type'], INVENTORY_MATERIALS, true)) $errors['material_type'] = 'Please choose a material.';
    if (!v_required($form['size']))  $errors['size'] = 'Thickness is required (e.g. 3 CM).';
    if (!v_max($form['size'], 30))   $errors['size'] = 'Thickness is too long (max 30 characters).';

    // Slab photo (required for a new slab, optional on edit)
    $imgRel = $slab['image']       ?? null;
    $imgTh  = $slab['image_thumb'] ?? null;
    $userTriedUpload = !empty($_FILES['image']['name']) || (($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);
    if ($userTriedUpload) {
        $errMsg = null;
        $res = handle_image_upload($_FILES['image'], 'inventory', $errMsg, 1400, 400, 82);
        if ($res) {
            if (!empty($slab['image'])) delete_uploaded_image($slab['image'], $slab['image_thumb']);
            $imgRel = $res['path']; $imgTh = $res['thumb'];
        } else {
            $errors['image'] = $errMsg ?: 'Image upload failed. Please try a different image.';
        }
    } elseif (!$imgRel) {
        $errors['image'] = 'Please upload a slab image.';
    }

    if (!$errors) {
        $bind = [
            ':name'          => $form['name'],
            ':material_type' => $form['material_type'],
            ':size'          => $form['size'],
            ':image'         => $imgRel,
            ':image_thumb'   => $imgTh ?: $imgRel,
            ':sort_order'    => $form['sort_order'],
            ':is_published'  => $form['is_published'],
        ];

        if ($id) {
            $bind[':id'] = $id;
            $pdo->prepare("UPDATE inventory_slabs SET name=:name, material_type=:material_type, size=:size, image=:image, image_thumb=:image_thumb, sort_order=:sort_order, is_published=:is_published WHERE id=:id")
                ->execute($bind);
        } else {
            $pdo->prepare("INSERT INTO inventory_slabs (name, material_type, size, image, image_thumb, sort_order, is_published) VALUES (:name,:material_type,:size,:image,:image_thumb,:sort_order,:is_published)")
                ->execute($bind);
            $id = (int)$pdo->lastInsertId();
        }

        flash('success', 'Slab saved.');
        header('Location: ' . $admin_url . 'inventory-form.php?id=' . $id);
        exit;
    }

    // PRG on validation errors.
    form_state_abort($errors, $form);
}

$page_title = $id ? 'Edit Slab' : 'New Slab';
$active     = 'inventory';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <a class="btn secondary sm" href="<?= e($admin_url) ?>inventory.php"><i class="fa-solid fa-arrow-left"></i> All Slabs</a>
</div>

<?php foreach ($errors as $msg): ?><div class="alert error"><?= e($msg) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="card">
        <div class="card-head"><h3>Slab Details</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Name *</label>
                    <input type="text" name="name" value="<?= e($form['name']) ?>" placeholder="e.g. Calacatta Gold Quartz" required>
                </div>
                <div class="field">
                    <label>Material *</label>
                    <select name="material_type" required>
                        <?php foreach (INVENTORY_MATERIALS as $m): ?>
                            <option value="<?= e($m) ?>" <?= $form['material_type'] === $m ? 'selected' : '' ?>><?= e(ucfirst($m)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="hint">Used for the filter buttons on the public page.</span>
                </div>
                <div class="field">
                    <label>Thickness *</label>
                    <input type="text" name="size" value="<?= e($form['size']) ?>" placeholder="3 CM" required>
                </div>
                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= e($form['sort_order']) ?>" step="1">
                    <span class="hint">Lower numbers appear first.</span>
                </div>
                <div class="field span-2">
                    <label style="display:flex;align-items:center;gap:8px">
                        <input type="checkbox" name="is_published" value="1" <?= $form['is_published'] ? 'checked' : '' ?> style="width:auto">
                        Published (show on /Inventory)
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Image</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label>Upload Image<?= !empty($slab['image']) ? '' : ' *' ?></label>
                    <input type="file" name="image" accept="image/*">
                    <span class="hint">Wide image works best (about 13:6, e.g. 1400×650). JPG/PNG/WEBP, max 8MB.</span>
                </div>
                <?php if (!empty($slab['image'])): ?>
                <div class="field">
                    <label>Current</label>
                    <img src="<?= e(asset_url($slab['image_thumb'] ?: $slab['image'])) ?>" alt="<?= e($slab['name']) ?>" style="max-width:320px;width:100%;aspect-ratio:13/6;object-fit:cover;display:block;border-radius:6px;border:1px solid var(--admin-border)">
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
        <a class="btn secondary" href="<?= e($admin_url) ?>inventory.php">Cancel</a>
        <button type="submit" class="btn"><i class="fa-solid fa-save"></i> Save Slab</button>
    </div>
</form>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
