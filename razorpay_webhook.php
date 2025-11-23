<?php
require_once 'db.php';
// Set this in Razorpay Dashboard to: BASE_URL/razorpay_webhook.php
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

if (!$signature) { http_response_code(400); echo 'Missing signature'; exit; }

$expected = hash_hmac('sha256', $payload, RAZORPAY_KEY_SECRET);
if (!hash_equals($expected, $signature)) { http_response_code(400); echo 'Bad signature'; exit; }

$event = json_decode($payload, true);
$type = $event['event'] ?? '';
if ($type === 'payment.captured') {
  $payment_id = $event['payload']['payment']['entity']['id'] ?? '';
  $amount = intval(($event['payload']['payment']['entity']['amount'] ?? 0)/100);
  $user_id = intval($event['payload']['payment']['entity']['notes']['user_id'] ?? 0);
  $ngo_id = intval($event['payload']['payment']['entity']['notes']['ngo_id'] ?? 0);

  if ($payment_id && $user_id && $amount>0) {
    // Create donation if not exists
    $stmt = $mysqli->prepare("SELECT id FROM donations WHERE payment_id=?");
    $stmt->bind_param('s', $payment_id);
    $stmt->execute();
    $stmt->bind_result($did);
    if ($stmt->fetch()) {
      $donation_id = $did;
    }
    $stmt->close();

    if (empty($donation_id)) {
      $stmt2 = $mysqli->prepare("INSERT INTO donations (user_id, type, amount, ngo_id, payment_id, status) VALUES (?, 'money', ?, ?, ?, 'paid')");
      $stmt2->bind_param('iiis', $user_id, $amount, $ngo_id, $payment_id);
      $stmt2->execute();
      $donation_id = $stmt2->insert_id;
      $stmt2->close();
    }

    // Create receipt if not exists
    $stmt3 = $mysqli->prepare("SELECT id FROM receipts WHERE donation_id=?");
    $stmt3->bind_param('i', $donation_id);
    $stmt3->execute();
    $stmt3->bind_result($rid);
    if (!$stmt3->fetch()) {
      $stmt4 = $mysqli->prepare("INSERT INTO receipts (donation_id, receipt_number) VALUES (?, CONCAT('RCT-', FLOOR(RAND()*1000000)))");
      $stmt4->bind_param('i', $donation_id);
      $stmt4->execute();
      $stmt4->close();
    }
    $stmt3->close();
  }
}
http_response_code(200);
echo 'OK';
?>