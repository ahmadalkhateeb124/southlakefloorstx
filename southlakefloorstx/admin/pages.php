<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

// Managed pages are fixed (Privacy, Terms). We don't allow adding arbitrary slugs
// from the admin — the routes only wire up a known set.
$managed = [
    'privacy' => 'Privacy Policy',
    'terms'   => 'Terms of Service',
];

$rows = [];
try {
    $stmt = $pdo->prepare('SELECT slug, title, body, updated_at FROM site_pages WHERE slug IN (' . implode(',', array_fill(0, count($managed), '?')) . ')');
    $stmt->execute(array_keys($managed));
    foreach ($stmt->fetchAll() as $r) $rows[$r['slug']] = $r;
} catch (Throwable $e) {
    flash('error', 'Run sql/migrations/2026_04_21_site_pages_and_faq.sql before using Pages.');
}

$page_title = 'Pages';
$active     = 'pages';
include __DIR__ . '/inc/layout_head.php';
?>

<div class="card">
    <div class="card-head"><h3>Static Pages</h3></div>
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr>
                    <th>Page</th>
                    <th>URL</th>
                    <th>Last updated</th>
                    <th class="text-right" style="width:140px">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($managed as $slug => $fallbackTitle):
                    $row = $rows[$slug] ?? null;
                    $title = $row['title'] ?? $fallbackTitle;
                    $updated = !empty($row['updated_at']) ? pretty_date($row['updated_at'], 'M d, Y H:i') : '—';
                ?>
                    <tr>
                        <td>
                            <a href="<?= e($admin_url) ?>page-form.php?slug=<?= e($slug) ?>"><strong><?= e($title) ?></strong></a>
                        </td>
                        <td><span class="small">/<?= e($slug) ?></span></td>
                        <td><span class="small"><?= e($updated) ?></span></td>
                        <td class="text-right actions">
                            <a class="btn sm secondary" href="<?= e($base_url) ?><?= e($slug) ?>" target="_blank" title="View on site"><i class="fa-solid fa-eye"></i></a>
                            <a class="btn sm" href="<?= e($admin_url) ?>page-form.php?slug=<?= e($slug) ?>"><i class="fa-solid fa-pen"></i> Edit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
