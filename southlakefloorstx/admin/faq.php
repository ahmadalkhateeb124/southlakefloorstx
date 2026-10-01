<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $q    = trim((string)($_POST['question'] ?? ''));
        $a    = trim((string)($_POST['answer']   ?? ''));
        $sort = (int)($_POST['sort_order'] ?? 0);
        $act  = isset($_POST['is_active']) ? 1 : 0;
        if ($q === '' || $a === '') {
            flash('error', 'Question and answer are required.');
        } else {
            $pdo->prepare('INSERT INTO faq_items (question, answer, sort_order, is_active) VALUES (:q, :a, :o, :s)')
                ->execute([':q' => $q, ':a' => $a, ':o' => $sort, ':s' => $act]);
            flash('success', 'FAQ item added.');
        }
    } elseif ($action === 'update') {
        $id   = (int)($_POST['id'] ?? 0);
        $q    = trim((string)($_POST['question'] ?? ''));
        $a    = trim((string)($_POST['answer']   ?? ''));
        $sort = (int)($_POST['sort_order'] ?? 0);
        $act  = isset($_POST['is_active']) ? 1 : 0;
        if ($id && $q !== '' && $a !== '') {
            $pdo->prepare('UPDATE faq_items SET question=:q, answer=:a, sort_order=:o, is_active=:s WHERE id=:id')
                ->execute([':q' => $q, ':a' => $a, ':o' => $sort, ':s' => $act, ':id' => $id]);
            flash('success', 'FAQ item updated.');
        } else {
            flash('error', 'Question and answer are required.');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $pdo->prepare('DELETE FROM faq_items WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'FAQ item deleted.');
        }
    }

    header('Location: ' . $admin_url . 'faq.php');
    exit;
}

$rows = [];
try {
    $rows = $pdo->query('SELECT id, question, answer, sort_order, is_active FROM faq_items ORDER BY sort_order ASC, id ASC')->fetchAll();
} catch (Throwable $e) {
    flash('error', 'Run sql/migrations/2026_04_21_site_pages_and_faq.sql before managing FAQs.');
}

$page_title = 'FAQ';
$active     = 'faq';
include __DIR__ . '/inc/layout_head.php';
?>

<div>
    <div class="card">
        <div class="card-head"><h3>Add FAQ Item</h3></div>
        <div class="card-body">
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create">
                <div class="form-grid">
                    <div class="field span-2">
                        <label>Question *</label>
                        <input type="text" name="question" required placeholder="e.g. How long does installation take?">
                    </div>
                    <div class="field span-2">
                        <label>Answer *</label>
                        <textarea name="answer" rows="5" required placeholder="Keep it clear and friendly — a few sentences is plenty."></textarea>
                    </div>
                    <div class="field">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" value="0">
                    </div>
                    <div class="field span-2">
                        <label style="display:flex;align-items:center;gap:8px">
                            <input type="checkbox" name="is_active" value="1" checked style="width:auto">
                            Active (visible on the FAQ page)
                        </label>
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;margin-top:10px">
                    <button type="submit" class="btn"><i class="fa-solid fa-plus"></i> Add FAQ</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>FAQ Items</h3></div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Question / Answer</th>
                        <th style="width:80px">Order</th>
                        <th style="width:80px">Active</th>
                        <th class="text-right" style="width:160px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="4" class="empty-row">No FAQ items yet.</td></tr>
                <?php else: foreach ($rows as $r): $fid = 'faq-form-' . (int)$r['id']; ?>
                    <tr>
                        <td>
                            <form id="<?= e($fid) ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            </form>
                            <input form="<?= e($fid) ?>" type="text" name="question" value="<?= e($r['question']) ?>" required placeholder="Question" style="margin-bottom:6px">
                            <textarea form="<?= e($fid) ?>" name="answer" rows="2" required placeholder="Answer"><?= e($r['answer']) ?></textarea>
                        </td>
                        <td><input form="<?= e($fid) ?>" type="number" name="sort_order" value="<?= (int)$r['sort_order'] ?>" style="width:70px"></td>
                        <td style="text-align:center"><input form="<?= e($fid) ?>" type="checkbox" name="is_active" value="1" <?= $r['is_active'] ? 'checked' : '' ?>></td>
                        <td class="text-right actions">
                            <button form="<?= e($fid) ?>" type="submit" name="action" value="update" class="btn sm" title="Save"><i class="fa-solid fa-save"></i></button>
                            <button form="<?= e($fid) ?>" type="submit" name="action" value="delete" class="btn sm danger" title="Delete" data-row-delete data-confirm-title="Delete FAQ" data-confirm-message="Delete this FAQ item? This cannot be undone."><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
