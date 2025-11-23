<?php
/**
 * Email Test Script
 * Use this to test if email sending is working
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/assets/php/mail_helper.php';

// Check if this is a POST request (form submission)
$test_result = '';
$test_email = '';
$test_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $test_email = trim($_POST['test_email'] ?? '');
    $test_name = trim($_POST['test_name'] ?? 'Test User');
    
    if (filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Capture any errors
        ob_start();
        $result = @send_otp_email($test_email, $test_name, $otp);
        $error_output = ob_get_clean();
        
        if ($result) {
            $test_result = '<div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <strong>✓ Success!</strong> Test email sent to ' . htmlspecialchars($test_email) . '<br>
                Check your inbox (and spam folder). OTP: <strong>' . $otp . '</strong>
            </div>';
        } else {
            $error_details = '';
            if ($error_output) {
                $error_details = '<br><small>Error: ' . htmlspecialchars($error_output) . '</small>';
            }
            $test_result = '<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <strong>✗ Failed!</strong> Could not send email. Check error logs for details.
                ' . $error_details . '
                <br><br><strong>Quick Fix:</strong> Make sure PHPMailer is installed. Visit <a href="download_phpmailer.php">download_phpmailer.php</a> to install.
            </div>';
        }
    } else {
        $test_result = '<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <strong>✗ Error!</strong> Invalid email address.
        </div>';
    }
}

// Check configuration
$config_status = [];
$config_status[] = 'USE_GMAIL_SMTP: ' . (defined('USE_GMAIL_SMTP') && USE_GMAIL_SMTP ? '✓ Enabled' : '✗ Disabled');
$config_status[] = 'USE_SMTP: ' . (defined('USE_SMTP') && USE_SMTP ? '✓ Enabled' : '✗ Disabled');
$config_status[] = 'GMAIL_USER: ' . (defined('GMAIL_USER') ? GMAIL_USER : 'Not set');
$config_status[] = 'GMAIL_PASS: ' . (defined('GMAIL_PASS') ? (strlen(GMAIL_PASS) > 0 ? '✓ Set (' . strlen(GMAIL_PASS) . ' chars)' : '✗ Empty') : '✗ Not set');
$config_status[] = 'SMTP_HOST: ' . (defined('SMTP_HOST') ? SMTP_HOST : 'Not set');
$config_status[] = 'PHPMailer: ' . (file_exists(__DIR__ . '/vendor/autoload.php') ? '✓ Installed' : '✗ Not installed');

?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Test - DonationHub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
        .config-box {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #4f46e5;
        }
        .config-box h3 {
            margin-top: 0;
            color: #1e293b;
        }
        .config-box pre {
            margin: 0;
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }
        form {
            margin: 30px 0;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        input:focus {
            outline: none;
            border-color: #4f46e5;
        }
        button {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }
        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #f59e0b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📧 Email Configuration Test</h1>
        
        <div class="config-box">
            <h3>Current Configuration</h3>
            <pre><?php echo implode("\n", $config_status); ?></pre>
        </div>
        
        <?php if (!file_exists(__DIR__ . '/vendor/autoload.php')): ?>
        <div class="warning">
            <strong>⚠ PHPMailer Not Installed</strong><br>
            To enable Gmail SMTP, please install PHPMailer:<br>
            <strong>Option 1:</strong> Run <code>composer require phpmailer/phpmailer</code> in terminal<br>
            <strong>Option 2:</strong> Visit <a href="install_phpmailer.php">install_phpmailer.php</a> to install automatically
        </div>
        <?php endif; ?>
        
        <?php if (defined('SMTP_HOST') && SMTP_HOST === 'www.gmail.com'): ?>
        <div class="warning">
            <strong>⚠ Configuration Error</strong><br>
            SMTP_HOST is set to "www.gmail.com" but should be "smtp.gmail.com"<br>
            This has been fixed automatically in the code.
        </div>
        <?php endif; ?>
        
        <?php echo $test_result; ?>
        
        <form method="POST">
            <label>Test Email Address:</label>
            <input type="email" name="test_email" value="<?php echo htmlspecialchars($test_email); ?>" required placeholder="your-email@example.com">
            
            <label>Test Name:</label>
            <input type="text" name="test_name" value="<?php echo htmlspecialchars($test_name); ?>" placeholder="Test User">
            
            <button type="submit">Send Test OTP Email</button>
        </form>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; color: #64748b; font-size: 14px;">
            <strong>Note:</strong> Check your server error logs if emails are not being sent.<br>
            Common issues: Wrong password, firewall blocking port 587, or PHPMailer not installed.
        </div>
    </div>
</body>
</html>

