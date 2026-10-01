<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();
ensure_clients_table($pdo);

$id = (int)($_GET['id'] ?? 0);
$client = null;

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM clients WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $client = $stmt->fetch();
    if (!$client) { flash('error', 'Client not found.'); header('Location: ' . $admin_url . 'clients.php'); exit; }
}

[$errors, $__restore] = form_state_restore();
$form = [
    'name'         => $client['name']         ?? '',
    'website_url'  => $client['website_url']  ?? '',
    'sort_order'   => $client['sort_order']   ?? 0,
    'is_published' => isset($client['is_published']) ? (int)$client['is_published'] : 1,
];
if ($__restore) $form = array_merge($form, $__restore);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $form['name']         = trim((string)($_POST['name'] ?? ''));
    $form['website_url']  = trim((string)($_POST['website_url'] ?? ''));
    $form['sort_order']   = (int)($_POST['sort_order'] ?? 0);
    $form['is_published'] = isset($_POST['is_published']) ? 1 : 0;

    if (!v_required($form['name'])) $errors['name'] = 'Client name is required.';
    if ($form['website_url'] !== '' && !filter_var($form['website_url'], FILTER_VALIDATE_URL)) {
        $errors['website_url'] = 'Website must be a valid URL (including http:// or https://).';
    }

    // Logo image (optional on edit, required for new client if no existing logo)
    $logoRel = $client['logo_path']  ?? null;
    $logoTh  = $client['logo_thumb'] ?? null;
    $userTriedUpload = !empty($_FILES['logo']['name']) || (($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);
    if ($userTriedUpload) {
        $errMsg = null;
        // Logos are typically small — cap width at 600, thumbs at 300.
        $res = handle_image_upload($_FILES['logo'], 'clients', $errMsg, 600, 300, 90);
        if ($res) {
            if (!empty($client['logo_path'])) delete_uploaded_image($client['logo_path'], $client['logo_thumb']);
            $logoRel = $res['path']; $logoTh = $res['thumb'];
        } else {
            $errors['logo'] = $errMsg ?: 'Logo upload failed. Please try a different image.';
        }
    } elseif (!$id && !$logoRel) {
        $errors['logo'] = 'Please upload a logo image.';
    }

    if (!$errors) {
        $bind = [
            ':name'         => $form['name'],
            ':website_url'  => $form['website_url'] ?: null,
            ':logo_path'    => $logoRel,
            ':logo_thumb'   => $logoTh,
            ':sort_order'   => $form['sort_order'],
            ':is_published' => $form['is_published'],
        ];

        if ($id) {
            $bind[':id'] = $id;
            $pdo->prepare("UPDATE clients SET name=:name, website_url=:website_url, logo_path=:logo_path, logo_thumb=:logo_thumb, sort_order=:sort_order, is_published=:is_published WHERE id=:id")
                ->execute($bind);
        } else {
            $pdo->prepare("INSERT INTO clients (name, website_url, logo_path, logo_thumb, sort_order, is_published) VALUES (:name,:website_url,:logo_path,:logo_thumb,:sort_order,:is_published)")
                ->execute($bind);
            $id = (int)$pdo->lastInsertId();
        }

        flash('success', 'Client saved.');
        header('Location: ' . $admin_url . 'client-form.php?id=' . $id);
        exit;
    }

    // PRG on validation errors.
    form_state_abort($errors, $form);
}

$page_title = $id ? 'Edit Client' : 'New Client';
$active     = 'clients';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <a class="btn secondary sm" href="<?= e($admin_url) ?>clients.php"><i class="fa-solid fa-arrow-left"></i> All Clients</a>
</div>

<?php foreach ($errors as $msg): ?><div class="alert error"><?= e($msg) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="card">
        <div class="card-head"><h3>Client Details</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field span-2">
                    <label>Name *</label>
                    <input type="text" name="name" value="<?= e($form['name']) ?>" placeholder="e.g. ABC Home Builders" required>
                </div>
                <div class="field span-2">
                    <label>Website URL</label>
                    <input type="url" name="website_url" value="<?= e($form['website_url']) ?>" placeholder="https://example.com">
                    <span class="hint">Optional — the logo will link to this address on the public page.</span>
                </div>
                <div class="field">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= e($form['sort_order']) ?>" step="1">
                    <span class="hint">Lower numbers appear first.</span>
                </div>
                <div class="field">
                    <label style="display:flex;align-items:center;gap:8px;margin-top:28px">
                        <input type="checkbox" name="is_published" value="1" <?= $form['is_published'] ? 'checked' : '' ?> style="width:auto">
                        Published (show on /clients)
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Logo</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="field">
                    <label>Upload Logo<?= $id ? '' : ' *' ?></label>
                    <input type="file" name="logo" accept="image/*">
                    <span class="hint">PNG with transparent background works best. JPG/WEBP also OK. Max 8MB.</span>
                </div>
                <?php if (!empty($client['logo_thumb'])): ?>
                <div class="field">
                    <label>Current</label>
                    <div style="background:#f5f2ec;padding:14px;border-radius:6px;border:1px solid var(--admin-border);display:inline-block">
                        <img src="<?= e(asset_url($client['logo_thumb'])) ?>" alt="<?= e($client['name']) ?>" style="max-width:220px;max-height:120px;display:block">
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
        <a class="btn secondary" href="<?= e($admin_url) ?>clients.php">Cancel</a>
        <button type="submit" class="btn"><i class="fa-solid fa-save"></i> Save Client</button>
    </div>
</form>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
