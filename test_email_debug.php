<?php
/**
 * Email Test Script with Debug Mode
 * This will show detailed error messages
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/assets/php/mail_helper.php';

// Check if this is a POST request
$test_result = '';
$test_email = '';
$test_name = '';
$debug_info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $test_email = trim($_POST['test_email'] ?? '');
    $test_name = trim($_POST['test_name'] ?? 'Test User');
    
    if (filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Enable PHPMailer debug mode
        $debug_info = "<h3>Debug Information:</h3><pre>";
        
        // Check PHPMailer installation
        $phpmailer_path = __DIR__ . '/vendor/phpmailer/phpmailer/src/';
        $debug_info .= "PHPMailer Path: {$phpmailer_path}\n";
        $debug_info .= "PHPMailer.php exists: " . (file_exists($phpmailer_path . 'PHPMailer.php') ? 'YES' : 'NO') . "\n";
        $debug_info .= "SMTP.php exists: " . (file_exists($phpmailer_path . 'SMTP.php') ? 'YES' : 'NO') . "\n";
        $debug_info .= "Exception.php exists: " . (file_exists($phpmailer_path . 'Exception.php') ? 'YES' : 'NO') . "\n\n";
        
        // Check autoload
        $autoload_path = __DIR__ . '/vendor/autoload.php';
        $debug_info .= "Autoload path: {$autoload_path}\n";
        $debug_info .= "Autoload exists: " . (file_exists($autoload_path) ? 'YES' : 'NO') . "\n\n";
        
        // Try to load PHPMailer
        if (file_exists($autoload_path)) {
            require_once $autoload_path;
            $debug_info .= "Autoload loaded\n";
            $debug_info .= "PHPMailer class exists: " . (class_exists('PHPMailer\PHPMailer\PHPMailer') ? 'YES' : 'NO') . "\n";
        }
        
        $debug_info .= "\nConfiguration:\n";
        $debug_info .= "USE_GMAIL_SMTP: " . (defined('USE_GMAIL_SMTP') && USE_GMAIL_SMTP ? 'TRUE' : 'FALSE') . "\n";
        $debug_info .= "GMAIL_USER: " . (defined('GMAIL_USER') ? GMAIL_USER : 'NOT SET') . "\n";
        $debug_info .= "GMAIL_PASS: " . (defined('GMAIL_PASS') && strlen(GMAIL_PASS) > 0 ? 'SET (' . strlen(GMAIL_PASS) . ' chars)' : 'NOT SET') . "\n";
        $debug_info .= "</pre>";
        
        // Try to send email with error capture
        try {
            $result = send_otp_email($test_email, $test_name, $otp);
            
            if ($result) {
                $test_result = '<div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 20px 0;">
                    <strong>✓ Success!</strong> Test email sent to ' . htmlspecialchars($test_email) . '<br>
                    Check your inbox (and spam folder). OTP: <strong>' . $otp . '</strong>
                </div>';
            } else {
                // Get last error
                $last_error = error_get_last();
                $error_msg = $last_error ? $last_error['message'] : 'Unknown error';
                
                $test_result = '<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 20px 0;">
                    <strong>✗ Failed!</strong> Could not send email.<br>
                    <strong>Error:</strong> ' . htmlspecialchars($error_msg) . '<br>
                    <br>Check error logs for more details.
                </div>';
            }
        } catch (Exception $e) {
            $test_result = '<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <strong>✗ Exception!</strong> ' . htmlspecialchars($e->getMessage()) . '<br>
                <small>' . htmlspecialchars($e->getTraceAsString()) . '</small>
            </div>';
        } catch (Throwable $e) {
            $test_result = '<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <strong>✗ Error!</strong> ' . htmlspecialchars($e->getMessage()) . '<br>
                <small>' . htmlspecialchars($e->getTraceAsString()) . '</small>
            </div>';
        }
    } else {
        $test_result = '<div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 20px 0;">
            <strong>✗ Error!</strong> Invalid email address.
        </div>';
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Test (Debug) - DonationHub</title>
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
        pre {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📧 Email Test (Debug Mode)</h1>
        
        <?php echo $debug_info; ?>
        
        <?php echo $test_result; ?>
        
        <form method="POST">
            <label>Test Email Address:</label>
            <input type="email" name="test_email" value="<?php echo htmlspecialchars($test_email ?: 'kartiksangada2004@gmail.com'); ?>" required>
            
            <label>Test Name:</label>
            <input type="text" name="test_name" value="<?php echo htmlspecialchars($test_name ?: 'kartik'); ?>" required>
            
            <button type="submit">Send Test OTP Email</button>
        </form>
        
        <div style="margin-top: 20px;">
            <a href="test_email.php" style="color: #4f46e5;">← Back to Normal Test</a>
        </div>
    </div>
</body>
</html>

