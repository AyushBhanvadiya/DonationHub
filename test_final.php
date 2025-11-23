<?php
/**
 * Final Test - Verify PHPMailer works
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

echo "<h1>Final PHPMailer Test</h1><pre>";

// Check if class exists
if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "✓ PHPMailer class exists!\n\n";
    
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        echo "✓ PHPMailer instance created!\n\n";
        
        // Configure for Gmail
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = GMAIL_USER;
        $mail->Password = str_replace(' ', '', trim(GMAIL_PASS));
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        echo "✓ SMTP configured!\n\n";
        
        // Test sending
        $mail->setFrom(GMAIL_USER, 'DonationHub');
        $mail->addAddress('kartiksangada2004@gmail.com', 'Test');
        $mail->Subject = 'Test Email';
        $mail->Body = 'This is a test email from PHPMailer.';
        
        echo "Attempting to send test email...\n";
        $result = $mail->send();
        
        if ($result) {
            echo "\n✅ SUCCESS! Email sent!\n";
        } else {
            echo "\n✗ Failed: " . $mail->ErrorInfo . "\n";
        }
    } catch (Exception $e) {
        echo "✗ Exception: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ PHPMailer class NOT FOUND\n";
    echo "\nTrying to load files directly...\n";
    
    require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';
    require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';
    require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
    
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        echo "✓ Class loaded after direct require!\n";
    } else {
        echo "✗ Still not found\n";
    }
}

echo "</pre>";
?>

