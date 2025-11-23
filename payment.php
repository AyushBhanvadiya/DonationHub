<?php
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['error' => 'Unauthorized']); exit; }

$amount = intval($_POST['amount'] ?? 0);
$ngo_id = intval($_POST['ngo_id'] ?? 0);
if ($amount <= 0) { echo json_encode(['error' => 'Invalid amount']); exit; }

// Create order via Razorpay REST
$orderData = [
  'amount' => $amount * 100, // paise
  'currency' => 'INR',
  'payment_capture' => 1,
  'notes' => ['user_id' => $_SESSION['user_id'], 'ngo_id' => $ngo_id]
];

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($orderData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpcode >= 200 && $httpcode < 300) {
  $order = json_decode($response, true);
  echo json_encode([
    'key' => RAZORPAY_KEY_ID,
    'order_id' => $order['id'],
    'amount' => $order['amount']
  ]);
} else {
  echo json_encode(['error' => 'Failed to create order']);
}
?>
