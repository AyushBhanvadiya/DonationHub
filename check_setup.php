<?php
/**
 * Setup Checker - Verify Email Configuration
 * This script checks if everything is configured correctly for OTP emails
 */

require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Check - DonationHub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 10px;
        }
        .check-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #ccc;
        }
        .check-item.pass {
            background: #d1fae5;
            border-left-color: #10b981;
        }
        .check-item.fail {
            background: #fee2e2;
            border-left-color: #ef4444;
        }
        .check-item.warning {
            background: #fef3c7;
            border-left-color: #f59e0b;
        }
        .check-item strong {
            display: block;
            margin-bottom: 5px;
        }
        .action-box {
            background: #eff6ff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }
        .action-box a {
            display: inline-block;
            background: #4f46e5;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            margin: 5px 5px 5px 0;
        }
        .action-box a:hover {
            background: #4338ca;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Email Setup Checker</h1>
        
        <?php
        $checks = [];
        $all_pass = true;
        
        // Check 1: Gmail SMTP Configuration
        if (defined('USE_GMAIL_SMTP') && USE_GMAIL_SMTP) {
            if (defined('GMAIL_USER') && !empty(GMAIL_USER)) {
                if (defined('GMAIL_PASS') && !empty(GMAIL_PASS)) {
                    $checks[] = ['status' => 'pass', 'message' => 'Gmail SMTP is configured correctly'];
                } else {
                    $checks[] = ['status' => 'fail', 'message' => 'GMAIL_PASS is not set'];
                    $all_pass = false;
                }
            } else {
                $checks[] = ['status' => 'fail', 'message' => 'GMAIL_USER is not set'];
                $all_pass = false;
            }
        } else {
            $checks[] = ['status' => 'warning', 'message' => 'USE_GMAIL_SMTP is disabled'];
        }
        
        // Check 2: Custom SMTP Configuration
        if (defined('USE_SMTP') && USE_SMTP) {
            $smtp_ok = true;
            $smtp_msg = 'Custom SMTP is configured';
            
            if (!defined('SMTP_HOST') || empty(SMTP_HOST)) {
                $smtp_ok = false;
                $smtp_msg = 'SMTP_HOST is not set';
            } elseif (SMTP_HOST === 'www.gmail.com') {
                $smtp_ok = false;
                $smtp_msg = 'SMTP_HOST is wrong (www.gmail.com should be smtp.gmail.com)';
            } elseif (SMTP_HOST !== 'smtp.gmail.com') {
                $smtp_msg = 'SMTP_HOST: ' . SMTP_HOST;
            }
            
            if (!defined('SMTP_USER') || empty(SMTP_USER)) {
                $smtp_ok = false;
                $smtp_msg = 'SMTP_USER is not set';
            }
            
            if (!defined('SMTP_PASS') || empty(SMTP_PASS)) {
                $smtp_ok = false;
                $smtp_msg = 'SMTP_PASS is not set';
            }
            
            $checks[] = [
                'status' => $smtp_ok ? 'pass' : 'fail',
                'message' => $smtp_msg
            ];
            if (!$smtp_ok) $all_pass = false;
        }
        
        // Check 3: PHPMailer Installation
        $phpmailer_paths = [
            __DIR__ . '/vendor/autoload.php',
            __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php',
            __DIR__ . '/vendor/composer/autoload_real.php'
        ];
        
        $phpmailer_found = false;
        foreach ($phpmailer_paths as $path) {
            if (file_exists($path)) {
                $phpmailer_found = true;
                break;
            }
        }
        
        if ($phpmailer_found) {
            $checks[] = ['status' => 'pass', 'message' => 'PHPMailer is installed'];
        } else {
            $checks[] = ['status' => 'fail', 'message' => 'PHPMailer is NOT installed'];
            $all_pass = false;
        }
        
        // Check 4: Admin Email
        if (defined('ADMIN_EMAIL') && !empty(ADMIN_EMAIL)) {
            $checks[] = ['status' => 'pass', 'message' => 'Admin email is set: ' . ADMIN_EMAIL];
        } else {
            $checks[] = ['status' => 'warning', 'message' => 'ADMIN_EMAIL is not set'];
        }
        
        // Display checks
        foreach ($checks as $check) {
            $class = $check['status'];
            $icon = $check['status'] === 'pass' ? '✓' : ($check['status'] === 'fail' ? '✗' : '⚠');
            echo "<div class='check-item {$class}'>";
            echo "<strong>{$icon} {$check['message']}</strong>";
            echo "</div>";
        }
        ?>
        
        <?php if (!$all_pass): ?>
        <div class="action-box">
            <h3>⚠ Setup Incomplete</h3>
            <p>Please fix the issues above. Quick actions:</p>
            <?php if (!$phpmailer_found): ?>
                <a href="download_phpmailer.php">📦 Install PHPMailer</a>
            <?php endif; ?>
            <a href="test_email.php">🧪 Test Email</a>
            <a href="README_EMAIL_FIX.md">📖 Read Setup Guide</a>
        </div>
        <?php else: ?>
        <div class="action-box" style="background: #d1fae5; border-left-color: #10b981;">
            <h3>✅ Setup Complete!</h3>
            <p>Everything looks good. You can now:</p>
            <a href="test_email.php">🧪 Test Email Sending</a>
            <a href="register.php">👤 Test Registration</a>
        </div>
        <?php endif; ?>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; color: #64748b; font-size: 14px;">
            <strong>Configuration Summary:</strong><br>
            USE_GMAIL_SMTP: <?php echo defined('USE_GMAIL_SMTP') && USE_GMAIL_SMTP ? 'TRUE' : 'FALSE'; ?><br>
            USE_SMTP: <?php echo defined('USE_SMTP') && USE_SMTP ? 'TRUE' : 'FALSE'; ?><br>
            SMTP_HOST: <?php echo defined('SMTP_HOST') ? SMTP_HOST : 'Not set'; ?><br>
            GMAIL_USER: <?php echo defined('GMAIL_USER') ? GMAIL_USER : 'Not set'; ?><br>
            PHPMailer: <?php echo $phpmailer_found ? 'Installed' : 'Not Installed'; ?>
        </div>
    </div>
</body>
</html>

