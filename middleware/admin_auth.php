<?php
require_once __DIR__ . '/../db.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: /donation-system-with-admin-webhook/admin/login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
  exit;
}
?>