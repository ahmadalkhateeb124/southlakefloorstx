<?php
// Shared admin HTML layout — top half. Pages set $page_title / $active before including this.
$page_title   ??= 'Dashboard';
$active       ??= '';
$hide_pagebar ??= false;

// Sidebar: icon rail (groups) + panel (links of the open group).
$__nav = [
    'home' => ['label' => 'Home', 'icon' => 'fa-house', 'items' => [
        'dashboard'    => ['Dashboard', 'dashboard.php', 'fa-gauge-high'],
    ]],
    'content' => ['label' => 'Content', 'icon' => 'fa-layer-group', 'items' => [
        'projects'     => ['Projects', 'projects.php', 'fa-diagram-project'],
        'services'     => ['Services', 'services.php', 'fa-screwdriver-wrench'],
        'blog'         => ['Blog', 'blog.php', 'fa-newspaper'],
        'categories'   => ['Categories', 'categories.php', 'fa-tags'],
    ]],
    'showroom' => ['label' => 'Showroom', 'icon' => 'fa-gem', 'items' => [
        'inventory'    => ['Inventory', 'inventory.php', 'fa-cubes'],
        'clients'      => ['Clients', 'clients.php', 'fa-handshake'],
    ]],
    'customers' => ['label' => 'Customers', 'icon' => 'fa-users', 'items' => [
        'leads'        => ['Leads', 'leads.php', 'fa-inbox'],
        'testimonials' => ['Reviews', 'testimonials.php', 'fa-star'],
    ]],
    'website' => ['label' => 'Website', 'icon' => 'fa-globe', 'items' => [
        'pages'        => ['Pages', 'pages.php', 'fa-file-lines'],
        'faq'          => ['FAQ', 'faq.php', 'fa-circle-question'],
    ]],
    'settings' => ['label' => 'Settings', 'icon' => 'fa-gear', 'items' => [
        'profile'      => ['Settings', 'profile.php', 'fa-sliders'],
    ]],
];
$__group = 'home';
$__pageIcon = 'fa-gauge-high';
foreach ($__nav as $__gk => $__g) {
    if (isset($__g['items'][$active])) { $__group = $__gk; $__pageIcon = $__g['items'][$active][2]; break; }
}

$__newLeads = 0;
if (is_logged_in() && isset($pdo)) {
    try { $__newLeads = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn(); }
    catch (Throwable $e) { $__newLeads = 0; }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($page_title) ?> — Texas Flooring CMS</title>
    <?php $__adminFav = function_exists('setting') ? trim((string)setting('favicon_path', '')) : ''; ?>
    <link rel="icon"          href="<?= e($base_url) ?><?= e($__adminFav ?: 'assets/images/site/favicon-64.png') ?>" type="image/png">
    <link rel="shortcut icon" href="<?= e($base_url) ?><?= e($__adminFav ?: 'assets/images/site/favicon-64.png') ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= e($base_url) ?><?= e($__adminFav ?: 'assets/images/site/apple-touch-icon.png') ?>">
    <?php if (is_logged_in()): ?>
    <link rel="manifest" href="<?= e($admin_url) ?>manifest">
    <meta name="theme-color" content="#b28333">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="TF Admin">
    <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php $__cssV = @filemtime(__DIR__ . '/../assets/css/admin.css') ?: time(); ?>
    <link rel="stylesheet" href="<?= e($admin_url) ?>assets/css/admin.css?v=<?= (int)$__cssV ?>">
</head>
<body class="admin-body admin-body--portal">
<div class="ap">

    <!-- Top header -->
    <header class="ap-top">
        <button type="button" class="ap-top__burger" id="sidebar-toggle" aria-label="Toggle menu" aria-controls="admin-sidebar" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <a href="<?= e($admin_url) ?>dashboard.php" class="ap-top__brand">
            <img src="<?= e(asset_url(setting('logo_path', 'assets/images/logo-2.png'))) ?>" alt="Southlake Floors TX">
        </a>

        <div class="ap-search" role="search">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" id="ap-search" placeholder="Search..." autocomplete="off" aria-label="Search admin pages">
            <div class="ap-search__results" id="ap-search-results" hidden>
                <?php foreach ($__nav as $__g): foreach ($__g['items'] as [$__lbl, $__href, $__ic]): ?>
                    <a href="<?= e($admin_url . $__href) ?>" data-label="<?= e(strtolower($__lbl . ' ' . $__g['label'])) ?>">
                        <i class="fa-solid <?= e($__ic) ?>"></i> <?= e($__lbl) ?> <small><?= e($__g['label']) ?></small>
                    </a>
                <?php endforeach; endforeach; ?>
            </div>
        </div>

        <div class="ap-top__actions">
            <?php if (is_logged_in()): ?>
            <button type="button" id="admin-install-btn" class="ap-btn-install" hidden>
                <i class="fa-solid fa-download"></i> Install App
            </button>
            <a href="<?= e($admin_url) ?>leads.php" class="ap-icon-btn" title="New leads" aria-label="New leads">
                <i class="fa-regular fa-bell"></i>
                <?php if ($__newLeads): ?><span class="ap-icon-btn__dot"><?= $__newLeads > 99 ? '99+' : $__newLeads ?></span><?php endif; ?>
            </a>
            <?php endif; ?>
            <a href="<?= e($base_url) ?>" target="_blank" rel="noopener" class="ap-icon-btn" title="View site" aria-label="View site">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
            <?php if (is_logged_in()): $u = admin_user(); ?>
            <div class="ap-user" id="ap-user">
                <button type="button" class="ap-user__btn" aria-haspopup="true" aria-expanded="false">
                    <span class="ap-user__avatar"><?= e(strtoupper(substr($u['name'] ?: $u['email'], 0, 1))) ?></span>
                    <span class="ap-user__meta">
                        <b><?= e($u['name'] ?: 'Administrator') ?></b>
                        <small>Administrator</small>
                    </span>
                    <i class="fa-solid fa-chevron-down ap-user__chev"></i>
                </button>
                <div class="ap-user__menu" role="menu">
                    <div class="ap-user__email"><?= e($u['email']) ?></div>
                    <a href="<?= e($admin_url) ?>profile.php" role="menuitem"><i class="fa-solid fa-sliders"></i> Settings</a>
                    <a href="<?= e($base_url) ?>" target="_blank" rel="noopener" role="menuitem"><i class="fa-solid fa-globe"></i> View site</a>
                    <a href="<?= e($admin_url) ?>logout.php" role="menuitem" class="danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- Sidebar: icon rail + section panel -->
    <aside class="ap-side" id="admin-sidebar">
        <nav class="ap-rail" aria-label="Sections">
            <?php foreach ($__nav as $__gk => $__g): ?>
                <button type="button" class="ap-rail__btn<?= $__gk === $__group ? ' active' : '' ?>" data-group="<?= e($__gk) ?>" title="<?= e($__g['label']) ?>" aria-label="<?= e($__g['label']) ?>">
                    <i class="fa-solid <?= e($__g['icon']) ?>"></i>
                    <?php if ($__gk === 'customers' && $__newLeads): ?><span class="ap-rail__dot"></span><?php endif; ?>
                </button>
            <?php endforeach; ?>
        </nav>
        <nav class="ap-panel" aria-label="Menu">
            <?php foreach ($__nav as $__gk => $__g): ?>
                <div class="ap-panel__group" data-group="<?= e($__gk) ?>"<?= $__gk === $__group ? '' : ' hidden' ?>>
                    <div class="ap-panel__title"><i class="fa-solid <?= e($__g['icon']) ?>"></i> <?= e($__g['label']) ?></div>
                    <?php foreach ($__g['items'] as $__key => [$__lbl, $__href, $__ic]): ?>
                        <a href="<?= e($admin_url . $__href) ?>" class="<?= $active === $__key ? 'active' : '' ?>">
                            <?= e($__lbl) ?>
                            <?php if ($__key === 'leads' && $__newLeads): ?><span class="ap-count"><?= $__newLeads ?></span><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </nav>
    </aside>
    <div class="ap-backdrop" id="sidebar-backdrop"></div>

    <main class="ap-main">
        <?php if (!$hide_pagebar): ?>
        <div class="ap-pagehead">
            <div class="ap-pagehead__eyebrow"><?= e($__nav[$__group]['label']) ?></div>
            <h1 class="page-title">
                <span class="ap-pagehead__icon"><i class="fa-solid <?= e($__pageIcon) ?>"></i></span>
                <?= e($page_title) ?>
            </h1>
        </div>
        <?php endif; ?>
        <div class="content">
            <?php
            $__flashes = flush_flash();
            if ($__flashes):
                $__iconMap = ['success' => 'fa-circle-check', 'error' => 'fa-circle-exclamation', 'warning' => 'fa-triangle-exclamation', 'info' => 'fa-circle-info'];
                $__titleMap = ['success' => 'Success', 'error' => 'Error', 'warning' => 'Warning', 'info' => 'Info'];
            ?>
            <div class="toast-stack" id="toast-stack">
                <?php foreach ($__flashes as $f):
                    $t = $f['type'] ?? 'info';
                    $ico = $__iconMap[$t] ?? 'fa-circle-info';
                    $tit = $__titleMap[$t] ?? ucfirst($t);
                ?>
                    <div class="toast <?= e($t) ?>" role="status" aria-live="polite">
                        <span class="t-icon"><i class="fa-solid <?= e($ico) ?>"></i></span>
                        <div class="t-body">
                            <div class="t-title"><?= e($tit) ?></div>
                            <div class="t-msg"><?= e($f['msg']) ?></div>
                        </div>
                        <button type="button" class="t-close" aria-label="Dismiss">&times;</button>
                        <span class="t-progress"></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
