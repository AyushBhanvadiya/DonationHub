<?php
require_once 'db.php';
$id = intval($_GET['id'] ?? 0);

$stmt = $mysqli->prepare('SELECT r.id, r.receipt_number, r.created_at, d.amount, 
                            CASE WHEN d.category REGEXP "^[0-9]+$" THEN (SELECT category_name FROM categories WHERE id = CAST(d.category AS UNSIGNED) LIMIT 1)
                                 ELSE d.category END AS category,
                            d.quantity, d.payment_id, u.name, u.email
                          FROM receipts r
                          JOIN donations d ON d.id = r.donation_id
                          JOIN users u ON u.id = d.user_id
                          WHERE r.id=? AND d.user_id=?');
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
$rc = $res->fetch_assoc();
$stmt->close();

if (!$rc) {
    die('Receipt not found');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - <?php echo htmlspecialchars($rc['receipt_number']); ?></title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 40px;
            color: #222;
            max-width: 800px;
            margin: 40px auto;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        h1 {
            margin: 0;
            color: #4f46e5;
            font-size: 28px;
        }
        .receipt-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .table th {
            background: #4f46e5;
            color: white;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-style: italic;
        }
        .no-print {
            text-align: center;
            margin: 20px 0;
        }
        .btn-print {
            background: #4f46e5;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
        }
        .btn-print:hover {
            background: #4338ca;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">📥 Print / Save as PDF</button>
    </div>
    
    <div class="header">
        <h1>DonationHub</h1>
        <p style="margin: 5px 0; color: #666;">Official Donation Receipt</p>
    </div>
    
    <div class="receipt-info">
        <div class="info-row">
            <strong>Receipt Number:</strong>
            <span><?php echo htmlspecialchars($rc['receipt_number']); ?></span>
        </div>
        <div class="info-row">
            <strong>Date:</strong>
            <span><?php echo date('F j, Y \a\t g:i A', strtotime($rc['created_at'])); ?></span>
        </div>
    </div>
    
    <h2 style="color: #334155; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px;">Donor Information</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($rc['name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($rc['email']); ?></p>
    
    <h2 style="color: #334155; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; margin-top: 30px;">Donation Details</h2>
    <table class="table">
        <tr>
            <th>Description</th>
            <th>Details</th>
        </tr>
        <tr>
            <td><strong>Donation Category</strong></td>
            <td><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', (string)$rc['category']))); ?></td>
        </tr>
        <?php if ($rc['quantity']): ?>
        <tr>
            <td><strong>Quantity</strong></td>
            <td><?php echo htmlspecialchars($rc['quantity']); ?></td>
        </tr>
        <?php endif; ?>
        <?php if ($rc['amount']): ?>
        <tr>
            <td><strong>Amount (INR)</strong></td>
            <td>₹<?php echo number_format($rc['amount']); ?></td>
        </tr>
        <?php endif; ?>
    </table>
    
    <?php if ($rc['payment_id']): ?>
        <p style="margin-top: 20px;"><strong>Payment ID:</strong> <?php echo htmlspecialchars($rc['payment_id']); ?></p>
    <?php endif; ?>
    
    <div class="footer">
        <p>Thank you for your generous contribution!</p>
        <p>This receipt is valid for tax purposes.</p>
    </div>
</body>
</html>
