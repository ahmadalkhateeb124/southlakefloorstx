<?php
require_once __DIR__ . '/inc/bootstrap.php';
header('Location: ' . (is_logged_in() ? $admin_url . 'dashboard.php' : $admin_url . 'login.php'));
exit;
