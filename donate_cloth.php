<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>
<?php include 'middleware/auth.php'; ?>
<?php
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $type = trim($_POST['type'] ?? '');
  $qty = intval($_POST['qty'] ?? 1);
  $ngo_id = intval($_POST['ngo'] ?? 3);
  if ($type && $qty > 0) {
    $stmt = $mysqli->prepare('INSERT INTO donations (user_id, type, item_title, quantity, ngo_id, status) VALUES (?, "cloth", ?, ?, ?, "pledged")');
    $stmt->bind_param('isii', $_SESSION['user_id'], $type, $qty, $ngo_id);
    $stmt->execute();
    $stmt->close();
    $success = 'Thanks! Our team will contact you for pickup/drop-off.';
  }
}
?>
<main class="container narrow">
  <h2>Donate Clothes</h2>
  <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
  <form method="post" class="form">
    <label>Cloth Type (e.g., Winter Jackets)<input type="text" name="type" required></label>
    <label>Quantity<input type="number" name="qty" min="1" value="1" required></label>
    <label>NGO/Charity
      <select name="ngo">
        <option value="3">WarmCloth Initiative</option>
        <option value="1">Helping Hands Trust</option>
        <option value="2">Books4All Foundation</option>
      </select>
    </label>
    <button class="btn" type="submit">Submit</button>
  </form>
</main>
<?php include 'partials/footer.php'; ?>
</body></html>
