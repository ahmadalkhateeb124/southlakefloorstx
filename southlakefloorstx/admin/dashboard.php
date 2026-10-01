<?php
require_once __DIR__ . '/inc/bootstrap.php';
require_login();

$stats = [
    'projects'        => (int)$pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
    'services'        => (int)$pdo->query('SELECT COUNT(*) FROM services')->fetchColumn(),
    'blog'            => (int)$pdo->query('SELECT COUNT(*) FROM blog_posts')->fetchColumn(),
    'leads'           => (int)$pdo->query('SELECT COUNT(*) FROM leads')->fetchColumn(),
    'new_leads'       => (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn(),
    'leads_this_week' => (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE created_at >= (NOW() - INTERVAL 7 DAY)")->fetchColumn(),
    'clients'         => (int)$pdo->query('SELECT COUNT(*) FROM clients')->fetchColumn(),
    'faq'             => (int)$pdo->query('SELECT COUNT(*) FROM faq_items')->fetchColumn(),
];

$recent_projects = $pdo->query('SELECT id, title, category, project_date, cover_thumb FROM projects ORDER BY id DESC LIMIT 5')->fetchAll();
$recent_blogs    = $pdo->query('SELECT id, title, post_date, featured_thumb, slug FROM blog_posts ORDER BY id DESC LIMIT 5')->fetchAll();
$recent_leads    = $pdo->query('SELECT id, first_name, last_name, email, phone, location, status, created_at FROM leads ORDER BY id DESC LIMIT 6')->fetchAll();

$me       = admin_user();
$hour     = (int)date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$today    = date('l, M d, Y');

$page_title   = 'Dashboard';
$active       = 'dashboard';
$hide_pagebar = true; // dashboard has its own greeting header
include __DIR__ . '/inc/layout_head.php';
?>

<div class="dash-greet">
    <div>
        <p class="dash-greet__day"><?= e(strtoupper($today)) ?></p>
        <h1 class="dash-greet__hi"><?= e($greeting) ?>, <span><?= e($me['name'] ?? 'Admin') ?></span> 👋</h1>
    </div>
    <div class="dash-greet__actions">
        <a class="btn" href="<?= e($admin_url) ?>leads.php"><i class="fa-solid fa-address-book"></i> View Leads</a>
        <a class="btn" href="<?= e($admin_url) ?>project-form.php"><i class="fa-solid fa-plus"></i> New Project</a>
    </div>
</div>

<?php $prev = $_SESSION['admin_prev_login'] ?? null; if ($prev && !empty($prev['at'])): ?>
<div class="last-login-note">
    <i class="fa-solid fa-shield-halved"></i>
    <span>
        Last sign-in: <strong><?= e(pretty_date($prev['at'], 'M d, Y · H:i')) ?></strong>
        <?php if (!empty($prev['ip'])): ?>from IP <code><?= e($prev['ip']) ?></code><?php endif; ?>.
        If that wasn't you, <a href="<?= e($admin_url) ?>profile.php#security">review activity</a> and change your password.
    </span>
</div>
<?php endif; ?>

<!-- Row 1: Primary KPIs -->
<div class="stats">
    <div class="stat-card kpi-red">
        <div class="ic"><i class="fa-solid fa-bell"></i></div>
        <div><div class="v"><?= $stats['new_leads'] ?></div><div class="l">New Leads</div></div>
    </div>
    <div class="stat-card kpi-orange">
        <div class="ic"><i class="fa-solid fa-address-book"></i></div>
        <div><div class="v"><?= $stats['leads'] ?></div><div class="l">Total Leads</div></div>
    </div>
    <div class="stat-card kpi-green">
        <div class="ic"><i class="fa-solid fa-diagram-project"></i></div>
        <div><div class="v"><?= $stats['projects'] ?></div><div class="l">Projects</div></div>
    </div>
    <div class="stat-card kpi-blue">
        <div class="ic"><i class="fa-solid fa-screwdriver-wrench"></i></div>
        <div><div class="v"><?= $stats['services'] ?></div><div class="l">Services</div></div>
    </div>
</div>

<!-- Row 2: Secondary stats -->
<div class="stats">
    <div class="stat-card--plain">
        <div class="l">Blog Posts</div>
        <div class="v"><?= $stats['blog'] ?></div>
    </div>
    <div class="stat-card--plain">
        <div class="l">Leads This Week</div>
        <div class="v"><?= $stats['leads_this_week'] ?></div>
    </div>
    <div class="stat-card--plain">
        <div class="l">Clients</div>
        <div class="v"><?= $stats['clients'] ?></div>
    </div>
    <div class="stat-card--plain">
        <div class="l">FAQ Items</div>
        <div class="v"><?= $stats['faq'] ?></div>
    </div>
</div>

<!-- 2-column: Recent Projects + Recent Blog -->
<div class="grid-2">
    <div class="card">
        <div class="card-head">
            <h3>Recent Projects</h3>
            <a class="btn sm" href="<?= e($admin_url) ?>project-form.php"><i class="fa-solid fa-plus"></i> New</a>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th></th><th>Title</th><th>Category</th><th>Date</th></tr></thead>
                <tbody>
                <?php if (!$recent_projects): ?>
                    <tr><td colspan="4" class="empty-row">No projects yet. Create your first project.</td></tr>
                <?php else: foreach ($recent_projects as $p): ?>
                    <tr>
                        <td><?php if ($p['cover_thumb']): ?><img class="thumb" src="<?= e(asset_url($p['cover_thumb'])) ?>" alt=""><?php endif; ?></td>
                        <td><a href="<?= e($admin_url) ?>project-form.php?id=<?= (int)$p['id'] ?>"><?= e($p['title']) ?></a></td>
                        <td><?= e(ucfirst($p['category'])) ?></td>
                        <td><?= e(pretty_date($p['project_date'])) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3>Recent Blog Posts</h3>
            <a class="btn sm" href="<?= e($admin_url) ?>blog-form.php"><i class="fa-solid fa-plus"></i> New</a>
        </div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th></th><th>Title</th><th>Date</th></tr></thead>
                <tbody>
                <?php if (!$recent_blogs): ?>
                    <tr><td colspan="3" class="empty-row">No posts yet.</td></tr>
                <?php else: foreach ($recent_blogs as $b): ?>
                    <tr>
                        <td><?php if ($b['featured_thumb']): ?><img class="thumb" src="<?= e(asset_url($b['featured_thumb'])) ?>" alt=""><?php endif; ?></td>
                        <td><a href="<?= e($admin_url) ?>blog-form.php?id=<?= (int)$b['id'] ?>"><?= e($b['title']) ?></a></td>
                        <td><?= e(pretty_date($b['post_date'])) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Full width: Recent Leads -->
<div class="card">
    <div class="card-head">
        <h3>Recent Leads</h3>
        <a class="btn secondary sm" href="<?= e($admin_url) ?>leads.php">View all</a>
    </div>
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Location</th><th>Status</th><th>When</th></tr>
            </thead>
            <tbody>
                <?php if (!$recent_leads): ?>
                    <tr><td colspan="6" class="empty-row">No leads yet.</td></tr>
                <?php else: foreach ($recent_leads as $l): ?>
                    <tr>
                        <td><?= e(trim($l['first_name'] . ' ' . $l['last_name'])) ?></td>
                        <td><?= e($l['email']) ?></td>
                        <td><?= e($l['phone']) ?></td>
                        <td><?= e($l['location']) ?></td>
                        <td><span class="badge <?= e($l['status']) ?>"><?= e($l['status']) ?></span></td>
                        <td><?= e(pretty_date($l['created_at'], 'M d, Y H:i')) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/inc/layout_foot.php'; ?>
