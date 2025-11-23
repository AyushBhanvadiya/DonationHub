<?php
require_once __DIR__ . '/../middleware/admin_auth.php';
$id = intval($_POST['id'] ?? 0);
if ($id>0) {
  $stmt = $mysqli->prepare("UPDATE donations SET status='fulfilled' WHERE id=?");
  $stmt->bind_param('i', $id);
  $stmt->execute();
  $stmt->close();
}
header('Location: /donation-system-with-admin-webhook/admin/index.php');
exit;
?>
