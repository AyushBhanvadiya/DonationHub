<?php
/**
 * Direct PHPMailer Test - Bypass autoloader
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Direct PHPMailer Test</h1>";
echo "<pre>";

$phpmailer_path = __DIR__ . '/vendor/phpmailer/phpmailer/src/';

echo "Testing direct file loading...\n\n";

// Load files directly in correct order
if (file_exists($phpmailer_path . 'Exception.php')) {
    require_once $phpmailer_path . 'Exception.php';
    echo "✓ Exception.php loaded\n";
} else {
    echo "✗ Exception.php NOT FOUND\n";
}

if (file_exists($phpmailer_path . 'SMTP.php')) {
    require_once $phpmailer_path . 'SMTP.php';
    echo "✓ SMTP.php loaded\n";
} else {
    echo "✗ SMTP.php NOT FOUND\n";
}

if (file_exists($phpmailer_path . 'PHPMailer.php')) {
    require_once $phpmailer_path . 'PHPMailer.php';
    echo "✓ PHPMailer.php loaded\n";
} else {
    echo "✗ PHPMailer.php NOT FOUND\n";
}

echo "\nChecking classes...\n";

// Check if classes exist
$classes_to_check = [
    'PHPMailer\PHPMailer\Exception',
    'PHPMailer\PHPMailer\SMTP',
    'PHPMailer\PHPMailer\PHPMailer'
];

foreach ($classes_to_check as $class) {
    if (class_exists($class, false)) {
        echo "✓ {$class} exists\n";
    } else {
        echo "✗ {$class} NOT FOUND\n";
    }
}

// Try to create instance
echo "\nTrying to create PHPMailer instance...\n";
try {
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        echo "✓ PHPMailer instance created successfully!\n";
        
        // Test SMTP configuration
        require_once __DIR__ . '/config.php';
        
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = GMAIL_USER;
        $mail->Password = str_replace(' ', '', trim(GMAIL_PASS));
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        echo "✓ SMTP configuration set\n";
        echo "\nPHPMailer is working correctly!\n";
    } else {
        echo "✗ Cannot create instance - class not found\n";
    }
} catch (Exception $e) {
    echo "✗ Exception: " . $e->getMessage() . "\n";
} catch (Throwable $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "</pre>";
?>

