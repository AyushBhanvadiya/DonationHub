<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>
<?php include 'middleware/auth.php'; ?>
<?php
$id = intval($_GET['id'] ?? 0);
$receipt = null;
$all_receipts = [];

if ($id > 0) {
  // Get specific receipt
  $stmt = $mysqli->prepare('SELECT r.id, r.receipt_number, r.created_at, d.amount,
                            CASE WHEN d.category REGEXP "^[0-9]+$" THEN (SELECT category_name FROM categories WHERE id = CAST(d.category AS UNSIGNED) LIMIT 1)
                                 ELSE d.category END AS category,
                            d.quantity, d.payment_id, u.name as user_name, u.email, d.status
                            FROM receipts r
                            JOIN donations d ON d.id = r.donation_id
                            JOIN users u ON u.id = d.user_id
                            WHERE r.id=? AND d.user_id=?');
  $stmt->bind_param('ii', $id, $_SESSION['user_id']);
  $stmt->execute();
  $res = $stmt->get_result();
  $receipt = $res->fetch_assoc();
  $stmt->close();
} else {
  // Get all receipts for the user
  $stmt = $mysqli->prepare('SELECT r.id, r.receipt_number, r.created_at, d.amount,
                            CASE WHEN d.category REGEXP "^[0-9]+$" THEN (SELECT category_name FROM categories WHERE id = CAST(d.category AS UNSIGNED) LIMIT 1)
                                 ELSE d.category END AS category,
                            d.quantity, d.payment_id, u.name as user_name, u.email, d.status
                            FROM receipts r
                            JOIN donations d ON d.id = r.donation_id
                            JOIN users u ON u.id = d.user_id
                            WHERE d.user_id=?
                            ORDER BY r.created_at DESC');
  $stmt->bind_param('i', $_SESSION['user_id']);
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) {
    $all_receipts[] = $row;
  }
  $stmt->close();
}
?>
<body class="home" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px 0;">
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
  <div class="receipt-header" style="text-align: center; margin-bottom: 40px;">
    <h1 style="color: white; font-size: 3rem; margin-bottom: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">📄 My Receipts</h1>
    <p style="color: rgba(255,255,255,0.9); font-size: 1.2rem;">Track all your donation receipts and download them anytime</p>
  </div>

  <?php if ($receipt): ?>
    <!-- Single Receipt View -->
    <div class="receipt-container" style="background: white; border-radius: 20px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); margin-bottom: 30px;">
      <div class="receipt-header-modern" style="border-bottom: 3px solid #4f46e5; padding-bottom: 20px; margin-bottom: 30px;">
        <h2 style="color: #4f46e5; font-size: 2.5rem; margin: 0;">Receipt #<?php echo htmlspecialchars($receipt['receipt_number']); ?></h2>
        <p style="color: #666; margin: 10px 0 0 0; font-size: 1.1rem;">Generated on <?php echo date('F j, Y \a\t g:i A', strtotime($receipt['created_at'])); ?></p>
      </div>
      
      <div class="receipt-details" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 30px;">
        <div class="detail-section">
          <h3 style="color: #333; margin-bottom: 15px; font-size: 1.3rem;">Donor Information</h3>
          <p style="margin: 8px 0; color: #666;"><strong>Name:</strong> <?php echo htmlspecialchars($receipt['user_name']); ?></p>
          <p style="margin: 8px 0; color: #666;"><strong>Email:</strong> <?php echo htmlspecialchars($receipt['email']); ?></p>
        </div>
        
        <div class="detail-section">
          <h3 style="color: #333; margin-bottom: 15px; font-size: 1.3rem;">Donation Details</h3>
          <p style="margin: 8px 0; color: #666;"><strong>Category:</strong> <?php echo htmlspecialchars(ucwords(str_replace('_',' ', (string)$receipt['category']))); ?></p>
          <?php if ($receipt['quantity']): ?>
            <p style="margin: 8px 0; color: #666;"><strong>Quantity:</strong> <?php echo htmlspecialchars($receipt['quantity']); ?></p>
          <?php endif; ?>
          <?php if ($receipt['amount']): ?>
            <p style="margin: 8px 0; color: #666;"><strong>Amount:</strong> ₹<?php echo htmlspecialchars($receipt['amount']); ?></p>
          <?php endif; ?>
          <p style="margin: 8px 0; color: #666;"><strong>Status:</strong> <span style="background: #10b981; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.9rem;"><?php echo ucfirst($receipt['status']); ?></span></p>
        </div>
      </div>
      
      <?php if ($receipt['payment_id']): ?>
        <div class="payment-info" style="background: #f8fafc; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
          <h3 style="color: #333; margin-bottom: 10px;">Payment Information</h3>
          <p style="margin: 0; color: #666;"><strong>Payment ID:</strong> <?php echo htmlspecialchars($receipt['payment_id']); ?></p>
        </div>
      <?php endif; ?>
      
      <div class="receipt-actions" style="text-align: center;">
        <a href="receipt_pdf.php?id=<?php echo $id; ?>" class="btn-modern" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-block; margin-right: 15px; box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3); transition: transform 0.3s ease;">📥 Download PDF</a>
        <a href="receipt.php" class="btn-modern-secondary" style="background: transparent; color: #4f46e5; padding: 15px 30px; border: 2px solid #4f46e5; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-block; transition: all 0.3s ease;">← Back to All Receipts</a>
      </div>
    </div>
    
  <?php elseif (!empty($all_receipts)): ?>
    <!-- All Receipts View -->
    <div class="receipts-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
      <?php foreach ($all_receipts as $receipt): ?>
        <div class="receipt-card" style="background: white; border-radius: 20px; padding: 30px; box-shadow: 0 15px 40px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid rgba(255,255,255,0.2);">
          <div class="receipt-card-header" style="border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 20px;">
            <h3 style="color: #4f46e5; font-size: 1.5rem; margin: 0 0 10px 0;">Receipt #<?php echo htmlspecialchars($receipt['receipt_number']); ?></h3>
            <p style="color: #666; margin: 0; font-size: 0.9rem;"><?php echo date('M j, Y', strtotime($receipt['created_at'])); ?></p>
          </div>
          
          <div class="receipt-card-body">
            <p style="margin: 8px 0; color: #333;"><strong>Category:</strong> <?php echo htmlspecialchars(ucwords(str_replace('_',' ', (string)$receipt['category']))); ?></p>
            <?php if ($receipt['quantity']): ?>
              <p style="margin: 8px 0; color: #333;"><strong>Quantity:</strong> <?php echo htmlspecialchars($receipt['quantity']); ?></p>
            <?php endif; ?>
            <?php if ($receipt['amount']): ?>
              <p style="margin: 8px 0; color: #333;"><strong>Amount:</strong> ₹<?php echo htmlspecialchars($receipt['amount']); ?></p>
            <?php endif; ?>
            <p style="margin: 8px 0; color: #333;"><strong>Status:</strong> <span style="background: #10b981; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem;"><?php echo ucfirst($receipt['status']); ?></span></p>
          </div>
          
          <div class="receipt-card-actions" style="margin-top: 20px; text-align: center;">
            <a href="receipt.php?id=<?php echo $receipt['id']; ?>" class="btn-modern-small" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; padding: 10px 20px; border-radius: 25px; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: inline-block; margin-right: 10px;">View Details</a>
            <a href="receipt_pdf.php?id=<?php echo $receipt['id']; ?>" class="btn-modern-small-secondary" style="background: transparent; color: #4f46e5; padding: 10px 20px; border: 2px solid #4f46e5; border-radius: 25px; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: inline-block;">Download</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    
  <?php else: ?>
    <!-- No Receipts -->
    <div class="no-receipts" style="text-align: center; background: white; border-radius: 20px; padding: 60px 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.1);">
      <div style="font-size: 4rem; margin-bottom: 20px;">📄</div>
      <h2 style="color: #333; margin-bottom: 15px; font-size: 2rem;">No Receipts Yet</h2>
      <p style="color: #666; font-size: 1.1rem; margin-bottom: 30px; line-height: 1.6;">Your donation receipts will appear here once your donations are fulfilled by our admin team.</p>
      <a href="donate.php" class="btn-modern" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; display: inline-block; box-shadow: 0 10px 30px rgba(79, 70, 229, 0.3);">Make a Donation</a>
    </div>
  <?php endif; ?>
</div>
<?php include 'partials/footer.php'; ?>

</body>

</html>