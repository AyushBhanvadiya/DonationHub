<?php
require_once __DIR__ . '/../db.php';
unset($_SESSION['admin_logged_in']);
header('Location: /donation-system-with-admin-webhook/admin/login.php');
exit;
?>
