<?php
require_once 'db.php';
// Only unset user session data, preserve admin session
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);
// Don't call session_destroy() as it would log out admin too
header('Location: index.php');
exit;
?>
