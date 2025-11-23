<?php
include 'partials/header.php';
include 'partials/navbar.php';
include 'middleware/auth.php';
require '../donation-system-with-admin-webhook/db.php';

$user_id = $_SESSION['user_id'];
$success = "";

// Handle profile update when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $mobile  = trim($_POST['mobile']);
    $address = trim($_POST['address']);

    $sql = "UPDATE users SET name = ?, email = ?, mobile = ?, address = ? WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("ssssi", $name, $email, $mobile, $address, $user_id);

    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
    } else {
        $success = "Error updating profile: " . $stmt->error;
    }
}

// Fetch updated user data
$result = $mysqli->query("SELECT * FROM users WHERE id = $user_id");
$user = $result->fetch_assoc();
?>

<style>
@keyframes fadeInUp {
  from { transform: translateY(30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

@keyframes slideInLeft {
  from { transform: translateX(-50px); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

@keyframes slideInRight {
  from { transform: translateX(50px); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.05); }
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  margin: 0;
  padding: 0;
  min-height: 100vh;
  position: relative;
  overflow-x: hidden;
}

.bg-animation {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: -1;
  overflow: hidden;
}

.floating-shapes {
  position: absolute;
  width: 100px;
  height: 100px;
  background: rgba(255,255,255,0.1);
  border-radius: 50%;
  animation: float 6s ease-in-out infinite;
}

.floating-shapes:nth-child(2) {
  width: 150px;
  height: 150px;
  animation: float 8s ease-in-out infinite reverse;
  top: 20%;
  right: 10%;
}

.floating-shapes:nth-child(3) {
  width: 80px;
  height: 80px;
  animation: float 10s ease-in-out infinite;
  bottom: 20%;
  left: 15%;
}

.hero-section {
  text-align: center;
  padding: 80px 0 60px;
  position: relative;
  z-index: 1;
}

.hero-badge {
  background: rgba(255,255,255,0.2);
  backdrop-filter: blur(10px);
  padding: 12px 24px;
  border-radius: 50px;
  display: inline-block;
  margin-bottom: 30px;
  border: 1px solid rgba(255,255,255,0.3);
  animation: fadeInUp 1s ease-out;
}

.hero-title {
  color: white;
  font-size: 3.5rem;
  font-weight: 800;
  margin: 0 0 20px 0;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
  background: linear-gradient(45deg, #fff, #f0f9ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  animation: slideInLeft 1s ease-out;
}

.hero-subtitle {
  color: rgba(255,255,255,0.9);
  font-size: 1.3rem;
  max-width: 600px;
  margin: 0 auto 40px;
  line-height: 1.6;
  animation: slideInRight 1s ease-out;
}

.profile-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 0 20px 60px;
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 40px;
  align-items: start;
}

.profile-info {
  background: rgba(255,255,255,0.95);
  padding: 30px 25px;
  border-radius: 20px;
  box-shadow: 0 15px 30px rgba(0,0,0,0.2);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,255,255,0.3);
  animation: slideInLeft 1s ease-out;
}

.profile-form-container {
  background: rgba(255,255,255,0.95);
  padding: 30px 25px;
  border-radius: 20px;
  box-shadow: 0 15px 30px rgba(0,0,0,0.2);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,255,255,0.3);
  animation: slideInRight 1s ease-out;
}

.section-title {
  color: #1e293b;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 30px;
  position: relative;
  padding-bottom: 15px;
}

.section-title::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 60px;
  height: 4px;
  background: linear-gradient(90deg, #4f46e5, #7c3aed);
  border-radius: 2px;
}

.profile-avatar {
  text-align: center;
  margin-bottom: 40px;
}

.avatar-container {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 20px;
  box-shadow: 0 20px 40px rgba(79, 70, 229, 0.3);
  animation: pulse 2s ease-in-out infinite;
}

.avatar-icon {
  font-size: 3rem;
  color: white;
}

.profile-details {
  text-align: center;
}

.profile-name {
  font-size: 1.8rem;
  font-weight: 700;
  color: #1e293b;
  margin-bottom: 10px;
}

.profile-email {
  color: #64748b;
  font-size: 1.1rem;
  margin-bottom: 30px;
}

.profile-stats {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
  margin-bottom: 30px;
}

.stat-item {
  background: #f8fafc;
  padding: 20px;
  border-radius: 15px;
  text-align: center;
  border-left: 4px solid #4f46e5;
  transition: all 0.3s ease;
}

.stat-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
}

.stat-number {
  font-size: 1.5rem;
  font-weight: 700;
  color: #4f46e5;
  margin-bottom: 5px;
}

.stat-label {
  font-size: 0.9rem;
  color: #64748b;
  font-weight: 600;
}

.alert {
  padding: 20px;
  border-radius: 15px;
  margin-bottom: 30px;
  text-align: center;
  font-weight: 600;
  font-size: 1.1rem;
  animation: fadeInUp 0.5s ease-out;
}

.success {
  background: linear-gradient(135deg, #d1fae5, #a7f3d0);
  color: #065f46;
  border: 2px solid #10b981;
}

.error {
  background: linear-gradient(135deg, #fee2e2, #fecaca);
  color: #991b1b;
  border: 2px solid #ef4444;
}

.form-group {
  margin-bottom: 25px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  color: #374151;
  font-weight: 600;
  font-size: 1rem;
}

.form-group input {
  width: 100%;
  padding: 15px 20px;
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  font-size: 1rem;
  transition: all 0.3s ease;
  background: #f9fafb;
}

.form-group input:focus {
  outline: none;
  border-color: #4f46e5;
  background: white;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.btn {
  display: inline-block;
  padding: 15px 30px;
  border: none;
  border-radius: 12px;
  font-weight: 600;
  cursor: pointer;
  font-size: 1rem;
  transition: all 0.3s ease;
  text-decoration: none;
  text-align: center;
  margin-top: 10px;
  position: relative;
  overflow: hidden;
}

.btn-primary {
  background: linear-gradient(135deg, #4f46e5, #7c3aed);
  color: white;
  box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 40px rgba(79, 70, 229, 0.6);
}

.btn-secondary {
  background: linear-gradient(135deg, #6b7280, #4b5563);
  color: white;
  box-shadow: 0 15px 35px rgba(107, 114, 128, 0.4);
}

.btn-secondary:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 40px rgba(107, 114, 128, 0.6);
}

.btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s ease;
}

.btn:hover::before {
  left: 100%;
}

@media (max-width: 768px) {
  .profile-container {
    grid-template-columns: 1fr;
    gap: 40px;
    padding: 0 15px 60px;
  }
  
  .hero-title {
    font-size: 2.5rem;
  }
  
  .profile-info,
  .profile-form-container {
    padding: 30px 20px;
  }
  
  .profile-stats {
    grid-template-columns: 1fr;
  }
}
</style>
<body class="home">
  <!-- Animated Background -->
  <div class="bg-animation">
    <div class="floating-shapes"></div>
    <div class="floating-shapes"></div>
    <div class="floating-shapes"></div>
  </div>

  <div class="hero-section">
    <div class="hero-badge">
      <span style="font-size: 0.9rem; font-weight: 600;">👤 My Account</span>
    </div>
    <h1 class="hero-title">My Profile</h1>
    <p class="hero-subtitle">Manage your account settings and personal information. Keep your profile updated to ensure the best experience with our donation platform.</p>
  </div>

  <div class="profile-container">
    <div class="profile-info">
      <h2 class="section-title">Profile Information</h2>
      
      <div class="profile-avatar">
        <div class="avatar-container">
          <div class="avatar-icon">👤</div>
        </div>
        <div class="profile-details">
          <div class="profile-name"><?= htmlspecialchars($user['name']) ?></div>
          <div class="profile-email"><?= htmlspecialchars($user['email']) ?></div>
        </div>
      </div>
      
      <div class="profile-stats">
        <?php
        // Get real donation statistics
        $donation_count = $mysqli->query("SELECT COUNT(*) as count FROM donations WHERE user_id = $user_id")->fetch_assoc()['count'];
        $total_amount = $mysqli->query("SELECT SUM(amount) as total FROM donations WHERE user_id = $user_id AND amount IS NOT NULL")->fetch_assoc()['total'] ?? 0;
        $completed_donations = $mysqli->query("SELECT COUNT(*) as count FROM donations WHERE user_id = $user_id AND status = 'completed'")->fetch_assoc()['count'];
        $pledged_donations = $mysqli->query("SELECT COUNT(*) as count FROM donations WHERE user_id = $user_id AND status = 'pledged'")->fetch_assoc()['count'];
        $impact_score = $completed_donations > 0 ? min(100, ($completed_donations * 20)) : 0;
        ?>
        <div class="stat-item">
          <div class="stat-number"><?= $donation_count ?></div>
          <div class="stat-label">Total Donations</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">₹<?= number_format($total_amount) ?></div>
          <div class="stat-label">Amount Donated</div>
        </div>
        <div class="stat-item">
          <div class="stat-number"><?= $pledged_donations ?></div>
          <div class="stat-label">Pending Donations</div>
        </div>
        <div class="stat-item">
          <div class="stat-number"><?= $impact_score ?>%</div>
          <div class="stat-label">Impact Score</div>
        </div>
      </div>
      
      <div style="background: #f8fafc; padding: 20px; border-radius: 15px; border-left: 4px solid #10b981;">
        <div style="font-size: 0.9rem; color: #64748b; font-weight: 600; margin-bottom: 10px;">🌟 Member Since</div>
        <div style="color: #1e293b; font-weight: 600;"><?= date('F Y', strtotime($user['created_at'] ?? 'now')) ?></div>
      </div>
    </div>

    <div class="profile-form-container">
      <h2 class="section-title">Update Profile</h2>
      <p style="color: #64748b; font-size: 1rem; margin-bottom: 30px;">Keep your information up to date to ensure smooth donation processing and communication.</p>

      <?php if ($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required placeholder="Enter your full name">
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required placeholder="Enter your email address">
        </div>

        <div class="form-group">
          <label for="mobile">Mobile Number</label>
          <input type="text" id="mobile" name="mobile" value="<?= htmlspecialchars($user['mobile']) ?>" required placeholder="Enter your mobile number">
        </div>

        <div class="form-group">
          <label for="address">Address</label>
          <input type="text" id="address" name="address" value="<?= htmlspecialchars($user['address']) ?>" required placeholder="Enter your address">
        </div>

        <button type="submit" class="btn btn-primary">
          <span>💾 Update Profile</span>
        </button>
        <a href="logout.php" class="btn btn-secondary">
          <span>🚪 Logout</span>
        </a>
      </form>
    </div>
  </div>

  <?php include 'partials/footer.php'; ?>
</body>