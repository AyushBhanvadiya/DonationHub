<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>
<?php
include 'db.php';

$successMsg = "";
$errorMsg = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $mobile = trim($_POST['mobile']);
  $message = trim($_POST['message']);

  // Validate mobile number
  if (!preg_match("/^[6-9][0-9]{9}$/", $mobile)) {
    $errorMsg = "❌ Invalid mobile number. Please enter a valid 10-digit number.";
  } else {
    $stmt = $mysqli->prepare("INSERT INTO contacts (name, email, mobile, message, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssss", $name, $email, $mobile, $message);

    if ($stmt->execute()) {
      $successMsg = "😊 Thank you, $name! We’ve received your message and will get back to you soon.";
    } else {
      $errorMsg = "Error: " . $stmt->error;
    }

    $stmt->close();
    $mysqli->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Contact Us - DonationHub</title>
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

.contact-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 0 20px;
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 40px;
  align-items: start;
}

    .contact-info {
      background: rgba(255,255,255,0.95);
      padding: 30px 25px;
      border-radius: 20px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.2);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.3);
      animation: slideInLeft 1s ease-out;
    }

    .contact-form-container {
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

    .contact-item {
      display: flex;
      align-items: center;
      margin-bottom: 30px;
      padding: 20px;
      background: #f8fafc;
      border-radius: 15px;
      border-left: 4px solid #4f46e5;
      transition: all 0.3s ease;
    }

    .contact-item:hover {
      transform: translateX(10px);
      box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
    }

    .contact-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 20px;
      font-size: 1.5rem;
      color: white;
      box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
    }

    .contact-details h4 {
      margin: 0 0 5px 0;
      color: #1e293b;
      font-size: 1.1rem;
      font-weight: 600;
    }

    .contact-details p {
      margin: 0;
      color: #64748b;
      font-size: 1rem;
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

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 15px 20px;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: #f9fafb;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #4f46e5;
      background: white;
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 120px;
    }

    .submit-btn {
      width: 100%;
      padding: 18px 30px;
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      color: white;
      border: none;
      border-radius: 15px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
      position: relative;
      overflow: hidden;
    }

    .submit-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 40px rgba(79, 70, 229, 0.6);
    }

    .submit-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s ease;
    }

    .submit-btn:hover::before {
      left: 100%;
    }

    @media (max-width: 768px) {
      .contact-container {
        grid-template-columns: 1fr;
        gap: 40px;
        padding: 0 15px;
      }
      
      .hero-title {
        font-size: 2.5rem;
      }
      
      .contact-info,
      .contact-form-container {
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body class="home">
  <!-- Animated Background -->
  <div class="bg-animation">
    <div class="floating-shapes"></div>
    <div class="floating-shapes"></div>
    <div class="floating-shapes"></div>
  </div>

  <div class="hero-section">
    <div class="hero-badge">
      <span style="font-size: 0.9rem; font-weight: 600;">💬 Get in Touch</span>
    </div>
    <h1 class="hero-title">Contact Us</h1>
    <p class="hero-subtitle">We'd love to hear from you! Drop us a message and we'll get back to you as soon as possible. Your feedback helps us improve and serve you better.</p>
  </div>

  <div class="contact-container">
    <div class="contact-info">
      <h2 class="section-title">Get in Touch</h2>
      <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 40px;">We're here to help and answer any question you might have. We look forward to hearing from you!</p>
      
      <div class="contact-item">
        <div class="contact-icon">📧</div>
        <div class="contact-details">
          <h4>Email Address</h4>
          <p>donationhub@gmail.com</p>
        </div>
      </div>
      
      <div class="contact-item">
        <div class="contact-icon">📞</div>
        <div class="contact-details">
          <h4>Phone Number</h4>
          <p>+91 81402 55951</p>
        </div>
      </div>
      
      <div class="contact-item">
        <div class="contact-icon">📍</div>
        <div class="contact-details">
          <h4>Location</h4>
          <p>India</p>
        </div>
      </div>
      
      <div class="contact-item">
        <div class="contact-icon">⏰</div>
        <div class="contact-details">
          <h4>Response Time</h4>
          <p>Within 24 hours</p>
        </div>
      </div>
    </div>

    <div class="contact-form-container">
      <h2 class="section-title">Send us a Message</h2>
      <p style="color: #64748b; font-size: 1rem; margin-bottom: 30px;">Fill out the form below and we'll get back to you as soon as possible.</p>

      <!-- Success / Error Messages -->
      <?php if ($successMsg): ?>
        <div class="alert success"><?= $successMsg; ?></div>
      <?php elseif ($errorMsg): ?>
        <div class="alert error"><?= $errorMsg; ?></div>
      <?php endif; ?>

      <!-- Contact Form -->
      <form method="post" action="">
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" required placeholder="Enter your full name">
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" required placeholder="Enter your email address">
        </div>

        <div class="form-group">
          <label for="mobile">Mobile Number</label>
          <input type="text" id="mobile" name="mobile" required pattern="[6-9][0-9]{9}" placeholder="Enter your 10-digit mobile number" title="Enter a valid 10-digit mobile number starting with 6-9">
        </div>

        <div class="form-group">
          <label for="message">Your Message</label>
          <textarea id="message" name="message" rows="5" required placeholder="Tell us how we can help you..."></textarea>
        </div>

        <button type="submit" class="submit-btn">
          <span>🚀 Send Message</span>
        </button>
      </form>
    </div>
  </div>

  <footer>
    <?php include 'partials/footer.php'; ?>
  </footer>
</body>

</html>