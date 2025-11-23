<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>
<?php
require_once __DIR__ . '/assets/php/mail_helper.php';

$errors = [];
$success = '';
$step = $_GET['step'] ?? 'register'; // 'register' or 'verify'
$email = $_SESSION['reg_email'] ?? '';

// Handle resend OTP
if (isset($_GET['resend']) && isset($_SESSION['reg_email']) && isset($_SESSION['reg_data'])) {
    $email = $_SESSION['reg_email'];
    $reg_data = $_SESSION['reg_data'];
    
    // Generate new OTP
    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    
    // Store OTP
    $stmt = $mysqli->prepare('INSERT INTO user_otps (email, otp, expires_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE otp=?, expires_at=?');
    $stmt->bind_param('sssss', $email, $otp, $expires_at, $otp, $expires_at);
    $stmt->execute();
    $stmt->close();
    
    // Send OTP email using enhanced function
    $otp_sent = send_otp_email($email, $reg_data['name'], $otp);
    if (!$otp_sent) {
        error_log("Failed to resend OTP email to: {$email}");
    }
    
    $success = 'OTP has been resent to your email.';
    $step = 'verify';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 'register') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mobile = $_POST['mobile'] ?? '';
        $address = $_POST['address'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$name) $errors[] = 'Name is required';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
        if (strlen($password) < 6) $errors[] = 'Password must be at least 6 chars';
        if (strlen($mobile) !== 10 || !ctype_digit($mobile)) $errors[] = 'Valid 10-digit mobile number required';

        if (!$errors) {
            // Check if email already exists
            $stmt = $mysqli->prepare('SELECT id FROM users WHERE email=?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            if ($stmt->get_result()->fetch_assoc()) {
                $errors[] = 'Email already registered. Please login.';
            } else {
                // Generate OTP
                $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));
                
                // Store OTP
                $stmt = $mysqli->prepare('INSERT INTO user_otps (email, otp, expires_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE otp=?, expires_at=?');
                $stmt->bind_param('sssss', $email, $otp, $expires_at, $otp, $expires_at);
                $stmt->execute();
                $stmt->close();
                
                // Store registration data in session
                $_SESSION['reg_data'] = [
                    'name' => $name,
                    'email' => $email,
                    'mobile' => $mobile,
                    'address' => $address,
                    'password' => $password
                ];
                $_SESSION['reg_email'] = $email;
                
                // Send OTP email using enhanced function
                $otp_sent = send_otp_email($email, $name, $otp);
                if (!$otp_sent) {
                    error_log("Failed to send OTP email to: {$email}");
                    // Still redirect to verification page - user can request resend
                }
                
                // Always redirect to verification (even if email fails, user can resend)
                header('Location: register.php?step=verify');
                exit;
            }
            $stmt->close();
        }
    } elseif ($step === 'verify') {
        $entered_otp = trim($_POST['otp'] ?? '');
        $email = $_SESSION['reg_email'] ?? '';
        
        if (!$email || !isset($_SESSION['reg_data'])) {
            $errors[] = 'Session expired. Please register again.';
            $step = 'register';
        } elseif (!$entered_otp) {
            $errors[] = 'Please enter the OTP';
        } else {
            // Verify OTP - get the latest unverified OTP for this email
            $stmt = $mysqli->prepare('SELECT id, expires_at, otp FROM user_otps WHERE email=? AND verified=0 ORDER BY created_at DESC LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $otp_data = $result->fetch_assoc();
            $stmt->close();
            
            // Check if OTP exists, matches entered OTP, and is not expired
            if ($otp_data && 
                isset($otp_data['otp']) && 
                trim($otp_data['otp']) === trim($entered_otp) && 
                strtotime($otp_data['expires_at']) > time()) {
                // OTP verified - create user
                $reg_data = $_SESSION['reg_data'];
                $password_hash = password_hash($reg_data['password'], PASSWORD_BCRYPT);
                
                $stmt = $mysqli->prepare('INSERT INTO users(name, email, mobile, address, password_hash, email_verified) VALUES(?,?,?,?,?,1)');
                $stmt->bind_param('sssss', $reg_data['name'], $reg_data['email'], $reg_data['mobile'], $reg_data['address'], $password_hash);
                
                if ($stmt->execute()) {
                    $user_id = $stmt->insert_id;
                    $stmt->close();
                    
                    // Mark OTP as verified
                    $stmt = $mysqli->prepare('UPDATE user_otps SET verified=1 WHERE email=? AND otp=?');
                    $stmt->bind_param('ss', $email, $entered_otp);
                    $stmt->execute();
                    $stmt->close();
                    
                    // Send confirmation email to user
                    $subject = 'Welcome to DonationHub - Registration Successful';
                    $message = "Hi {$reg_data['name']},\r\n\r\nThank you for registering with DonationHub!\r\n\r\nYour account has been successfully created and verified.\r\nStart donating and make an impact today!\r\n\r\nThanks,\r\nDonationHub Team";
                    @send_app_mail($reg_data['email'], $subject, $message, $reg_data['name']);
                    
                    // Send notification email to admin
                    $admin_email = defined('ADMIN_EMAIL') ? ADMIN_EMAIL : (defined('SMTP_FROM') ? SMTP_FROM : 'admin@donationhub.local');
                    $admin_subject = 'New User Registration - DonationHub';
                    $admin_message = "A new user has registered on DonationHub:\r\n\r\nName: {$reg_data['name']}\r\nEmail: {$reg_data['email']}\r\nMobile: {$reg_data['mobile']}\r\nAddress: {$reg_data['address']}\r\nRegistered at: " . date('Y-m-d H:i:s') . "\r\n\r\nUser ID: {$user_id}";
                    @send_app_mail($admin_email, $admin_subject, $admin_message, 'Admin');
                    
                    // Clear session
                    unset($_SESSION['reg_data']);
                    unset($_SESSION['reg_email']);
                    
                    $success = 'Registration successful! Your email has been verified. Please login.';
                    $step = 'register';
                } else {
                    $errors[] = 'Database error. Please try again.';
                }
            } else {
                $errors[] = 'Invalid or expired OTP. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - DonationHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
        }
        .body-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 480px;
            width: 100%;
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .register-header h2 {
            font-size: 2rem;
            color: #1e293b;
            margin-bottom: 8px;
            font-weight: 700;
        }
        .register-header p {
            color: #64748b;
            font-size: 0.95rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            color: #334155;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }
        .form-group input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
        }
        .btn-secondary {
            width: 100%;
            padding: 14px;
            background: transparent;
            color: #4f46e5;
            border: 2px solid #4f46e5;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        .btn-secondary:hover {
            background: #4f46e5;
            color: white;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .otp-input-group {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .otp-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
        }
        .otp-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .resend-otp {
            text-align: center;
            margin-top: 15px;
            color: #64748b;
            font-size: 0.9rem;
        }
        .resend-otp a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }
        .resend-otp a:hover {
            text-decoration: underline;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            font-size: 0.9rem;
        }
        .login-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="body-content">
    <div class="register-container">
        <div class="register-header">
            <h2><?php echo $step === 'verify' ? 'Verify Email' : 'Create Account'; ?></h2>
            <p><?php echo $step === 'verify' ? 'Enter the OTP sent to your email' : 'Join us and make a difference'; ?></p>
        </div>
        
        <?php if($errors): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo implode('<br>', $errors); ?>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($step === 'verify'): ?>
            <?php if (isset($_GET['resend'])): ?>
                <div class="alert alert-success" style="background: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem;">
                    <i class="fas fa-info-circle"></i> If you don't see the OTP email, check your spam folder or click "Resend" again.
                </div>
            <?php endif; ?>
            <form method="post" action="register.php?step=verify">
                <div class="form-group">
                    <label>Enter OTP</label>
                    <input type="text" name="otp" maxlength="6" pattern="[0-9]{6}" placeholder="000000" required autofocus style="text-align: center; font-size: 1.5rem; letter-spacing: 8px; font-weight: 700;">
                    <p style="font-size: 0.85rem; color: #64748b; margin-top: 8px; text-align: center;">
                        Check your email inbox and spam folder for the 6-digit OTP code
                    </p>
                </div>
                <button type="submit" class="btn-primary">Verify Email</button>
                <div class="resend-otp">
                    Didn't receive OTP? <a href="register.php?resend=1">Resend OTP</a>
                </div>
            </form>
        <?php else: ?>
            <form method="post" action="register.php">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" name="name" required placeholder="John Doe" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" required placeholder="john@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Mobile Number</label>
                    <input type="text" name="mobile" pattern="[0-9]{10}" title="Enter a valid 10-digit mobile number" required placeholder="9876543210" maxlength="10">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Address</label>
                    <input type="text" name="address" required placeholder="Your full address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Minimum 6 characters" minlength="6">
                </div>
                <button type="submit" class="btn-primary">Register</button>
            </form>
        <?php endif; ?>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
    </div>
    <?php include 'partials/footer.php'; ?>
</body>
</html>
