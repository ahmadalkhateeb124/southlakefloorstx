<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name     = trim((string)($_POST['name']     ?? ''));
        $location = trim((string)($_POST['location'] ?? ''));
        $rating   = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $quote    = trim((string)($_POST['quote']    ?? ''));
        $service  = trim((string)($_POST['service']  ?? ''));
        $rdate    = trim((string)($_POST['review_date'] ?? ''));
        $sort     = (int)($_POST['sort_order'] ?? 0);
        $pub      = isset($_POST['is_published']) ? 1 : 0;
        if ($name === '' || $quote === '') {
            flash('error', 'Name and quote are required.');
        } else {
            $pdo->prepare('INSERT INTO testimonials (name, location, rating, quote, service, review_date, sort_order, is_published) VALUES (:n, :l, :r, :q, :s, :d, :o, :p)')
                ->execute([
                    ':n' => $name, ':l' => $location, ':r' => $rating, ':q' => $quote,
                    ':s' => $service, ':d' => $rdate ?: null, ':o' => $sort, ':p' => $pub,
                ]);
            flash('success', 'Testimonial added.');
        }
    } elseif ($action === 'update') {
        $id       = (int)($_POST['id'] ?? 0);
        $name     = trim((string)($_POST['name']     ?? ''));
        $location = trim((string)($_POST['location'] ?? ''));
        $rating   = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $quote    = trim((string)($_POST['quote']    ?? ''));
        $service  = trim((string)($_POST['service']  ?? ''));
        $rdate    = trim((string)($_POST['review_date'] ?? ''));
        $sort     = (int)($_POST['sort_order'] ?? 0);
        $pub      = isset($_POST['is_published']) ? 1 : 0;
        if ($id && $name !== '' && $quote !== '') {
            $pdo->prepare('UPDATE testimonials SET name=:n, location=:l, rating=:r, quote=:q, service=:s, review_date=:d, sort_order=:o, is_published=:p WHERE id=:id')
                ->execute([
                    ':n' => $name, ':l' => $location, ':r' => $rating, ':q' => $quote,
                    ':s' => $service, ':d' => $rdate ?: null, ':o' => $sort, ':p' => $pub, ':id' => $id,
                ]);
            flash('success', 'Testimonial updated.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $pdo->prepare('DELETE FROM testimonials WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'Testimonial deleted.');
        }
    }
    header('Location: ' . $admin_url . 'testimonials.php');
    exit;
}

$rows = [];
try {
    // Pending (is_published = 0) reviews first so the admin sees them on top.
    $rows = $pdo->query('SELECT * FROM testimonials ORDER BY is_published ASC, sort_order ASC, id DESC')->fetchAll();
    $__pending = (int)$pdo->query('SELECT COUNT(*) FROM testimonials WHERE is_published = 0')->fetchColumn();
} catch (Throwable $e) {
    flash('error', 'Run sql/migrations/2026_04_25_testimonials.sql before managing testimonials.');
}

$page_title = 'Testimonials';
$active     = 'testimonials';
include __DIR__ . '/inc/layout_head.php';
?>

<div>
    <div class="card">
        <div class="card-head"><h3>Add Testimonial</h3></div>
        <div class="card-body">
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create">
                <div class="form-grid">
                    <div class="field">
                        <label>Customer Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Sarah M.">
                    </div>
                    <div class="field">
                        <label>Location</label>
                        <input type="text" name="location" placeholder="Southlake, TX">
                    </div>
                    <div class="field">
                        <label>Rating *</label>
                        <select name="rating" required>
                            <option value="5" selected>5 stars</option>
                            <option value="4">4 stars</option>
                            <option value="3">3 stars</option>
                            <option value="2">2 stars</option>
                            <option value="1">1 star</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Service</label>
                        <input type="text" name="service" placeholder="e.g. Hardwood Flooring">
                    </div>
                    <div class="field">
                        <label>Review Date</label>
                        <input type="date" name="review_date" value="<?= e(date('Y-m-d')) ?>">
                    </div>
                    <div class="field">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" value="10">
                    </div>
                    <div class="field span-2">
                        <label>Quote *</label>
                        <textarea name="quote" rows="4" required placeholder="What the customer said about the work…"></textarea>
                    </div>
                    <div class="field span-2">
                        <label style="display:flex;align-items:center;gap:8px">
                            <input type="checkbox" name="is_published" value="1" checked style="width:auto">
                            Published (show on website)
                        </label>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:10px">
                    <button type="submit" class="btn"><i class="fa-solid fa-plus"></i> Add Testimonial</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3>All Testimonials</h3>
            <?php if (!empty($__pending)): ?>
            <span class="badge new" style="display:inline-flex;align-items:center;gap:6px;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;padding:5px 10px;border-radius:999px;font-size:12px;font-weight:600;">
                <i class="fa-solid fa-circle" style="font-size:7px;"></i>
                <?= (int)$__pending ?> pending review<?= $__pending === 1 ? '' : 's' ?> awaiting approval
            </span>
            <?php endif; ?>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Customer / Quote</th>
                        <th style="width:90px">Rating</th>
                        <th style="width:90px">Order</th>
                        <th style="width:80px">Active</th>
                        <th class="text-right" style="width:160px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="5" class="empty-row">No testimonials yet.</td></tr>
                <?php else: foreach ($rows as $r): $fid = 'tt-form-' . (int)$r['id']; ?>
                    <tr>
                        <td>
                            <form id="<?= e($fid) ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            </form>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:6px">
                                <input form="<?= e($fid) ?>" type="text" name="name" value="<?= e($r['name']) ?>" required placeholder="Name">
                                <input form="<?= e($fid) ?>" type="text" name="location" value="<?= e($r['location']) ?>" placeholder="Location">
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:6px">
                                <input form="<?= e($fid) ?>" type="text" name="service" value="<?= e($r['service']) ?>" placeholder="Service">
                                <input form="<?= e($fid) ?>" type="date" name="review_date" value="<?= e($r['review_date']) ?>">
                            </div>
                            <textarea form="<?= e($fid) ?>" name="quote" rows="3" required placeholder="Quote"><?= e($r['quote']) ?></textarea>
                        </td>
                        <td>
                            <select form="<?= e($fid) ?>" name="rating" style="width:80px">
                                <?php foreach ([5,4,3,2,1] as $rv): ?>
                                    <option value="<?= $rv ?>" <?= (int)$r['rating'] === $rv ? 'selected' : '' ?>><?= $rv ?> ★</option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input form="<?= e($fid) ?>" type="number" name="sort_order" value="<?= (int)$r['sort_order'] ?>" style="width:70px"></td>
                        <td style="text-align:center"><input form="<?= e($fid) ?>" type="checkbox" name="is_published" value="1" <?= $r['is_published'] ? 'checked' : '' ?>></td>
                        <td class="text-right actions">
                            <button form="<?= e($fid) ?>" type="submit" name="action" value="update" class="btn sm" title="Save"><i class="fa-solid fa-save"></i></button>
                            <button form="<?= e($fid) ?>" type="submit" name="action" value="delete" class="btn sm danger" title="Delete" data-row-delete data-confirm-title="Delete testimonial" data-confirm-message="Delete this testimonial? This cannot be undone."><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
