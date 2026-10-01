<?php
require_once __DIR__ . '/inc/bootstrap.php';
logout_admin();
header('Location: ' . $admin_url . 'login.php');
exit;
