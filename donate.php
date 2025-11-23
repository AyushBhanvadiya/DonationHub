<?php 
// keep your existing includes (do not change these)
include 'partials/header.php';
include 'partials/navbar.php';
include 'middleware/auth.php';

// DB connection (same as your project)
require_once __DIR__ . '/db.php';

// init
$success = '';
$error = '';
$categories = [];

// Fetch categories safely
$result = $mysqli->query("SELECT id, category_name FROM categories ORDER BY category_name ASC");
if ($result) {
    $categories = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
} else {
    // optional: set error if categories couldn't be fetched
    $error = 'Could not load categories: ' . $mysqli->error;
}

// Handle form submit on same page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize incoming values
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    // note: qty is expected to come from the visible numeric input named "qty"
    $qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;
    $ngo_id = isset($_POST['ngo']) ? intval($_POST['ngo']) : 0;
    $other_name = trim($_POST['other_name'] ?? '');
    $other_description = trim($_POST['other_description'] ?? '');

    // basic validation
    if ($category_id <= 0) {
        $error = 'Please select a valid category.';
    } elseif ($qty <= 0) {
        $error = 'Please enter a valid quantity.';
    } else {
        $status = 'pledged';
        $created_at = date('Y-m-d H:i:s');

        $stmt = $mysqli->prepare('INSERT INTO donations (user_id, category, quantity, status, created_at, other_name, other_description) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('iiissss', $_SESSION['user_id'], $category_id, $qty, $status, $created_at, $other_name, $other_description);
            if ($stmt->execute()) {
                $success = 'Thanks! Our team will contact you for pickup/drop-off.';
                // Notify user via in-app message
                $uid = intval($_SESSION['user_id']);
                $msg = 'Your donation was recorded successfully. We will coordinate pickup/drop.';
                $adminId = 1;
                $stmtMsg = $mysqli->prepare('INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)');
                if ($stmtMsg) { $stmtMsg->bind_param('iis', $adminId, $uid, $msg); @$stmtMsg->execute(); $stmtMsg->close(); }
                // Email
                $r = $mysqli->query("SELECT name,email FROM users WHERE id={$uid} LIMIT 1");
                if ($r && $u=$r->fetch_assoc()) { @mail($u['email'], 'Donation received - DonationHub', "Hi {$u['name']},\r\n\r\nYour donation has been recorded. We will contact you for pickup/drop.\r\n\r\nThanks,\r\nDonationHub", 'From: no-reply@donationhub.local'); }
            } else {
                $error = 'Database error: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = 'Prepare failed: ' . $mysqli->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Make a Donation - Help Make a Difference</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <style>
        /* (kept your styles unchanged where possible; added .quantity-number) */
        @keyframes fadeInUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes slideInLeft { from { transform: translateX(-50px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .donation-container { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 60px 0; position: relative; overflow: hidden; }
        .donation-container::before { content: ''; position: absolute; inset:0; background: url('https://images.pexels.com/photos/7130532/pexels-photo-7130532.jpeg?auto=compress&cs=tinysrgb&w=1600') center/cover; opacity: 0.1; z-index:0; }
        .donation-content { position: relative; z-index:1; max-width:1000px; margin:0 auto; padding:0 20px; }
        .donation-header { text-align:center; margin-bottom:60px; animation:fadeInUp 1s ease-out; }
        .donation-header h1 { color:white; font-size:3.5rem; font-weight:800; margin:0 0 20px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .donation-header p { color:rgba(255,255,255,0.9); font-size:1.3rem; max-width:600px; margin:0 auto; line-height:1.6; }
        .donation-form-container { background:white; border-radius:30px; padding:50px; box-shadow:0 30px 80px rgba(0,0,0,0.2); animation:slideInLeft 1s ease-out; position:relative; overflow:hidden; }
        .donation-form-container::before { content:''; position:absolute; top:0; left:0; right:0; height:5px; background:linear-gradient(90deg, #4f46e5, #7c3aed, #ec4899); }
        .form-title { text-align:center; margin-bottom:40px; }
        .form-title h2 { color:#333; font-size:2.5rem; margin:0 0 10px 0; font-weight:700; }
        .form-title p { color:#666; font-size:1.1rem; margin:0; }
        .form-group { margin-bottom:30px; }
        .form-group label { display:block; color:#333; font-weight:600; margin-bottom:12px; font-size:1.1rem; }
        .form-group select, .form-group input { width:100%; padding:18px 24px; border:2px solid #e5e7eb; border-radius:15px; font-size:1.1rem; transition:all 0.3s ease; background:#f8fafc; }
        .form-group select:focus, .form-group input:focus { outline:none; border-color:#4f46e5; background:white; box-shadow:0 0 0 3px rgba(79,70,229,0.1); }
        .donation-categories { display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:20px; margin-bottom:30px; }
        .category-card { border:2px solid #e5e7eb; border-radius:20px; padding:25px; text-align:center; cursor:pointer; transition:all 0.3s ease; background:#f8fafc; user-select:none; }
        .category-card:hover { border-color:#4f46e5; background:white; transform:translateY(-5px); box-shadow:0 15px 35px rgba(79,70,229,0.1); }
        .category-card.selected { border-color:#4f46e5; background:linear-gradient(135deg, #4f46e5, #7c3aed); color:white; }
        .category-icon { font-size:3rem; margin-bottom:15px; }
        .category-name { font-size:1.2rem; font-weight:600; margin:0; }
        .quantity-section { background:#f8fafc; border-radius:20px; padding:30px; margin-bottom:30px; text-align:center; }
        .quantity-input { display:flex; align-items:center; gap:20px; max-width:360px; margin:0 auto; justify-content:center; }
        .quantity-btn { width:50px; height:50px; border:2px solid #4f46e5; background:white; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:1.5rem; font-weight:bold; color:#4f46e5; transition:all 0.3s ease; user-select:none; }
        .quantity-btn:focus { outline:none; box-shadow:0 0 0 3px rgba(79,70,229,0.12); }
        .quantity-btn:hover { background:#4f46e5; color:white; transform:scale(1.05); }
        .quantity-display { font-size:2rem; font-weight:700; color:#333; min-width:60px; text-align:center; display:none; } /* hidden; using numeric input instead */
        .quantity-number { width:120px; padding:12px 10px; border-radius:12px; border:2px solid #e5e7eb; font-size:1.4rem; text-align:center; background:#fff; }
        .submit-section { text-align:center; margin-top:40px; }
        .btn-donate { background: linear-gradient(135deg, #4f46e5, #7c3aed); color:white; padding:20px 50px; border:none; border-radius:50px; font-size:1.3rem; font-weight:700; cursor:pointer; transition:all 0.3s ease; box-shadow:0 15px 35px rgba(79,70,229,0.3); position:relative; overflow:hidden; }
        .btn-donate:hover { transform:translateY(-3px); box-shadow:0 20px 40px rgba(79,70,229,0.4); }
        .alert { padding:20px; border-radius:15px; margin-bottom:30px; font-weight:600; animation:fadeInUp 0.5s ease-out; }
        .alert-success { background:#d1fae5; color:#065f46; border:2px solid #10b981; }
        .alert-danger { background:#fee2e2; color:#991b1b; border:2px solid #ef4444; }
        @media (max-width:768px) { .donation-header h1 { font-size:2.5rem; } .donation-form-container { padding:30px 20px; margin:0 10px; } .donation-categories { grid-template-columns:1fr; } .quantity-number { width:100px; } }
    </style>
</head>
<body>
<div class="donation-container">
    <div class="donation-content">
        <div class="donation-header">
            <h1>💝 Make a Donation</h1>
            <p>Choose what you'd like to donate and help make a real difference in someone's life. Every contribution matters.</p>
        </div>

        <div class="donation-form-container">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    ❌ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="form-title">
                <h2>What would you like to donate?</h2>
                <p>Select a category and specify the quantity</p>
            </div>

            <form method="post" id="donationForm" autocomplete="off">
                <div class="form-group">
                    <label for="category_id">Choose Donation Type:</label>
                    <div class="donation-categories">
                        <?php foreach ($categories as $cat): ?>
                            <div class="category-card" data-category-id="<?php echo (int)$cat['id']; ?>" onclick="selectCategory(event, <?php echo (int)$cat['id']; ?>, '<?php echo htmlspecialchars($cat['category_name'], ENT_QUOTES); ?>')">
                                <div class="category-icon">
                                    <?php 
                                    $icon = '📦';
                                    $nameLower = strtolower($cat['category_name']);
                                    if (strpos($nameLower, 'book') !== false) $icon = '📚';
                                    elseif (strpos($nameLower, 'cloth') !== false) $icon = '👕';
                                    elseif (strpos($nameLower, 'money') !== false) $icon = '💰';
                                    elseif (strpos($nameLower, 'food') !== false) $icon = '🍎';
                                    echo $icon;
                                    ?>
                                </div>
                                <p class="category-name"><?php echo htmlspecialchars($cat['category_name']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="category_id" name="category_id" required>
                </div>

                <div class="quantity-section">
                    <label>Quantity:</label>
                    <div class="quantity-input" role="group" aria-label="Quantity controls">
                        <button type="button" class="quantity-btn" id="qtyMinus" aria-label="Decrease quantity">−</button>

                        <!-- visible number input for manual typing -->
                        <input type="number" id="quantityNumber" class="quantity-number" name="qty" min="1" max="100" step="1" value="1" aria-label="Quantity">

                        <button type="button" class="quantity-btn" id="qtyPlus" aria-label="Increase quantity">+</button>
                    </div>
                    <!-- keep legacy hidden input removed (now numeric input carries name="qty") -->
                </div>

                <div id="otherFields" style="display:none; background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:18px; margin-bottom:20px;">
                  <div class="form-group">
                    <label for="other_name">Donation Name</label>
                    <input type="text" id="other_name" name="other_name" placeholder="e.g., Toys, Stationery" />
                  </div>
                  <div class="form-group">
                    <label for="other_description">Donation Description</label>
                    <input type="text" id="other_description" name="other_description" placeholder="Short description" />
                  </div>
                </div>

                <div class="submit-section">
                    <button type="submit" class="btn-donate">
                        🚀 Submit Donation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/*
  Behavior:
  - users can type a number in #quantityNumber and use ± buttons
  - quantity is clamped between MIN_QTY and MAX_QTY
  - selectCategory(event, id, name) marks card selected and sets hidden input
  - money donation opens the payment link in a new tab
*/

(function(){
    const MIN_QTY = 1;
    const MAX_QTY = 100;

    let selectedCategoryId = null;

    const qtyInput = document.getElementById('quantityNumber');
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const donationForm = document.getElementById('donationForm');
    const categoryHidden = document.getElementById('category_id');

    // clamp helper
    function setQuantity(n) {
        let num = parseInt(n, 10);
        if (isNaN(num)) num = MIN_QTY;
        if (num < MIN_QTY) num = MIN_QTY;
        if (num > MAX_QTY) num = MAX_QTY;
        qtyInput.value = num;
    }

    // buttons
    qtyMinus.addEventListener('click', function(){
        setQuantity(parseInt(qtyInput.value || '1', 10) - 1);
    });
    qtyPlus.addEventListener('click', function(){
        setQuantity(parseInt(qtyInput.value || '1', 10) + 1);
    });

    // sanitize while typing: allow only digits
    qtyInput.addEventListener('input', function(){
        // remove non-digit chars
        const sanitized = this.value.replace(/[^\d-]/g, '');
        if (sanitized !== this.value) this.value = sanitized;
        // don't clamp to MIN while user typing empty; only if there's a number
        if (this.value !== '') {
            let n = parseInt(this.value, 10);
            if (!isNaN(n)) {
                if (n < MIN_QTY) this.value = MIN_QTY;
                if (n > MAX_QTY) this.value = MAX_QTY;
            }
        }
    });

    qtyInput.addEventListener('blur', function(){
        if (this.value === '' || parseInt(this.value, 10) < MIN_QTY) {
            setQuantity(MIN_QTY);
        } else {
            setQuantity(this.value);
        }
    });

    // form submit validation
    donationForm.addEventListener('submit', function(e){
        // ensure category selected
        if (!selectedCategoryId) {
            e.preventDefault();
            alert('Please select a donation category first.');
            return false;
        }
        // ensure qty valid
        let q = parseInt(qtyInput.value || '0', 10);
        if (isNaN(q) || q < MIN_QTY) {
            e.preventDefault();
            alert('Please enter a valid quantity (minimum ' + MIN_QTY + ').');
            setQuantity(MIN_QTY);
            return false;
        }
        if (q > MAX_QTY) {
            e.preventDefault();
            alert('Maximum quantity is ' + MAX_QTY + '.');
            setQuantity(MAX_QTY);
            return false;
        }
        // set hidden field in case some other code expects it
        categoryHidden.value = selectedCategoryId || '';
    });

    // expose selectCategory globally because we call inline onclick from PHP
    window.selectCategory = function(event, categoryId, categoryName) {
        // normalize event and find card
        let el = event && event.target ? event.target : null;
        let card = null;
        if (el && typeof el.closest === 'function') {
            card = el.closest('.category-card');
        }
        if (!card) {
            // fallback: try to find by data attribute
            const cards = document.querySelectorAll('.category-card');
            for (let c of cards) {
                if (parseInt(c.getAttribute('data-category-id'), 10) === parseInt(categoryId, 10)) {
                    card = c;
                    break;
                }
            }
        }

        // remove previous selection
        document.querySelectorAll('.category-card').forEach(c => c.classList.remove('selected'));
        // add class to chosen card
        if (card) card.classList.add('selected');

        selectedCategoryId = parseInt(categoryId, 10) || null;
        categoryHidden.value = selectedCategoryId || '';

        // money donation opens payment link in new tab (keeps user on form)
        if (typeof categoryName === 'string' && categoryName.toLowerCase().includes('money')) {
            // open new tab to your payment link
            try { window.open("https://rzp.io/rzp/GnbmZ1L", "_blank"); } catch (e) { /* ignore */ }
            return;
        }

        // show other fields if category contains "other"
        const showOther = typeof categoryName === 'string' && categoryName.toLowerCase().includes('other');
        document.getElementById('otherFields').style.display = showOther ? 'block' : 'none';
    };

    // small hover transitions (kept from original)
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            if (!this.classList.contains('selected')) {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            }
        });
        card.addEventListener('mouseleave', function() {
            if (!this.classList.contains('selected')) {
                this.style.transform = 'translateY(0) scale(1)';
            }
        });
        // allow keyboard selection (accessibility)
        card.setAttribute('tabindex', '0');
        card.addEventListener('keydown', function(e){
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const id = this.getAttribute('data-category-id');
                const name = this.querySelector('.category-name') ? this.querySelector('.category-name').textContent : '';
                window.selectCategory({ target: this }, id, name);
            }
        });
    });

    // initialize quantity
    setQuantity(qtyInput.value || MIN_QTY);
})();
</script>

<footer style="margin-top:122px;">
<?php include 'partials/footer.php'; ?>
</footer>
</body>
</html>
