<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete' && $id) {
        $pdo->prepare('DELETE FROM leads WHERE id = :id')->execute([':id' => $id]);
        flash('success', 'Lead deleted.');
    } elseif ($action === 'status' && $id) {
        $status = $_POST['status'] ?? 'new';
        if (in_array($status, ['new', 'contacted', 'archived'], true)) {
            $pdo->prepare('UPDATE leads SET status = :s WHERE id = :id')->execute([':s' => $status, ':id' => $id]);
            flash('success', 'Lead updated.');
        }
    }
    header('Location: ' . $admin_url . 'leads.php' . (($_POST['q'] ?? '') !== '' ? '?q=' . urlencode($_POST['q']) : '') . (($_POST['status_filter'] ?? '') !== '' ? ($_POST['q'] ? '&' : '?') . 'status=' . urlencode($_POST['status_filter']) : ''));
    exit;
}

$q = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$sql = 'SELECT * FROM leads WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (first_name LIKE :q OR last_name LIKE :q OR email LIKE :q OR phone LIKE :q OR location LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if (in_array($statusFilter, ['new', 'contacted', 'archived'], true)) {
    $sql .= ' AND status = :st';
    $params[':st'] = $statusFilter;
}
$sql .= ' ORDER BY created_at DESC, id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();

$page_title = 'Leads';
$active     = 'leads';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="toolbar">
    <form method="get">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search name, email, phone..." style="width:260px;padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
        <select name="status" style="padding:9px 12px;border:1px solid var(--admin-border);border-radius:6px">
            <option value="">All statuses</option>
            <?php foreach (['new','contacted','archived'] as $s): ?>
                <option value="<?= $s ?>" <?= $statusFilter === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn secondary sm" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
        <?php if ($q !== '' || $statusFilter !== ''): ?><a class="btn secondary sm" href="<?= e($admin_url) ?>leads.php">Reset</a><?php endif; ?>
    </form>
    <span class="small"><?= count($leads) ?> lead<?= count($leads) === 1 ? '' : 's' ?></span>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Message</th><th>Received</th><th class="text-right" style="width:170px">Actions</th></tr>
            </thead>
            <tbody>
                <?php if (!$leads): ?>
                    <tr><td colspan="6" class="empty-row">No leads found.</td></tr>
                <?php else: foreach ($leads as $l): ?>
                    <tr>
                        <td><strong><?= e(trim($l['first_name'] . ' ' . $l['last_name'])) ?></strong></td>
                        <td><a href="mailto:<?= e($l['email']) ?>"><?= e($l['email']) ?></a></td>
                        <td><?php if ($l['phone']): ?><a href="tel:<?= e($l['phone']) ?>"><?= e($l['phone']) ?></a><?php endif; ?></td>
                        <td class="msg-cell">
                            <?php $msg = (string)($l['message'] ?? ''); $long = mb_strlen($msg) > 30; ?>
                            <?php if ($msg === ''): ?>
                                <span class="small" style="color:var(--admin-muted)">—</span>
                            <?php elseif ($long): ?>
                                <details class="msg-details">
                                    <summary><?= e(mb_strimwidth($msg, 0, 30, '…')) ?></summary>
                                    <div class="msg-full"><?= nl2br(e($msg)) ?></div>
                                </details>
                            <?php else: ?>
                                <span class="small"><?= e($msg) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= e(pretty_date($l['created_at'], 'M d, Y H:i')) ?></td>
                        <td class="text-right actions">
                            <form method="post" style="display:inline" data-confirm="Delete this lead?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
                                <input type="hidden" name="q" value="<?= e($q) ?>">
                                <input type="hidden" name="status_filter" value="<?= e($statusFilter) ?>">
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
