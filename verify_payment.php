<?php
require_once 'db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false]); exit; }

$payment_id = $_POST['razorpay_payment_id'] ?? '';
$order_id = $_POST['razorpay_order_id'] ?? '';
$signature = $_POST['razorpay_signature'] ?? '';
$amount = intval($_POST['amount'] ?? 0);

if (!$payment_id || !$order_id || !$signature) { echo json_encode(['success'=>false]); exit; }

$body = $order_id . '|' . $payment_id;
$expected_signature = hash_hmac('sha256', $body, RAZORPAY_KEY_SECRET);

if (hash_equals($expected_signature, $signature)) {
    // Store donation (schema: user_id, category, amount, quantity, payment_id, status)
    $stmt = $mysqli->prepare('INSERT INTO donations (user_id, category, amount, payment_id, status) VALUES (?, "money", ?, ?, "paid")');
    $stmt->bind_param('iis', $_SESSION['user_id'], $amount, $payment_id);
    $stmt->execute();
    $donation_id = $stmt->insert_id;
    $stmt->close();

    // Create receipt
    $stmt2 = $mysqli->prepare('INSERT INTO receipts (donation_id, receipt_number) VALUES (?, CONCAT("RCT-", FLOOR(RAND()*1000000)))');
    $stmt2->bind_param('i', $donation_id);
    $stmt2->execute();
    $receipt_id = $stmt2->insert_id;
    $stmt2->close();

    // Send confirmation email via helper
    require_once __DIR__ . '/assets/php/mail_helper.php';
    $uid = intval($_SESSION['user_id']);
    $res = $mysqli->query("SELECT name,email FROM users WHERE id={$uid} LIMIT 1");
    if ($res && $user = $res->fetch_assoc()) {
        $subject = 'Thank you for your donation - DonationHub';
        $message = "Hello {$user['name']},\r\n\r\nThank you for your generous donation of Rs {$amount}. Your payment (ID: {$payment_id}) was successful.\r\nReceipt ID: {$receipt_id}.\r\n\r\nWith gratitude,\r\nDonationHub";
        @send_app_mail($user['email'], $subject, $message, $user['name']);
    }

    // In-app message
    $uid = intval($_SESSION['user_id']);
    $msg = 'Thank you for your donation. Your payment was successful!';
    $adminId = 1;
    $stmtMsg = $mysqli->prepare('INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)');
    if ($stmtMsg) { $stmtMsg->bind_param('iis', $adminId, $uid, $msg); @$stmtMsg->execute(); $stmtMsg->close(); }

    echo json_encode(['success'=>true, 'receipt_id' => $receipt_id]);
} else {
    echo json_encode(['success'=>false]);
}
?>
