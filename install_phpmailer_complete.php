<?php
/**
 * Complete PHPMailer Installation - Downloads and installs all required files
 */

set_time_limit(300);
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Complete PHPMailer Installation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        pre { background: #f8fafc; padding: 15px; border-radius: 8px; overflow-x: auto; font-size: 13px; }
        .success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .info { background: #eff6ff; color: #1e40af; padding: 15px; border-radius: 8px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Complete PHPMailer Installation</h1>
        <pre>
<?php

$src_dir = __DIR__ . '/vendor/phpmailer/phpmailer/src';
$required_files = [
    'PHPMailer.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/PHPMailer.php',
    'SMTP.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/SMTP.php',
    'Exception.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/Exception.php'
];

// Ensure directory exists
if (!is_dir($src_dir)) {
    mkdir($src_dir, 0755, true);
    echo "✓ Created src directory\n";
}

echo "Downloading PHPMailer files from GitHub...\n\n";

$all_success = true;
$downloaded = 0;

foreach ($required_files as $file => $url) {
    $file_path = $src_dir . '/' . $file;
    
    echo "Downloading {$file}...\n";
    
    // Check if file exists and is a placeholder
    if (file_exists($file_path)) {
        $content = file_get_contents($file_path);
        if (strpos($content, 'placeholder') !== false || filesize($file_path) < 1000) {
            echo "  (Replacing placeholder file)\n";
            unlink($file_path);
        }
    }
    
    // Download file
    $content = false;
    
    // Try curl first
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        $content = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code !== 200 || strlen($content) < 100) {
            $content = false;
        }
    }
    
    // Fallback to file_get_contents
    if ($content === false) {
        $context = stream_context_create([
            'http' => [
                'timeout' => 30,
                'follow_location' => true,
                'user_agent' => 'Mozilla/5.0'
            ]
        ]);
        $content = @file_get_contents($url, false, $context);
    }
    
    if ($content !== false && strlen($content) > 100) {
        if (file_put_contents($file_path, $content)) {
            $size = filesize($file_path);
            echo "  ✓ {$file} downloaded successfully ({$size} bytes)\n";
            $downloaded++;
        } else {
            echo "  ✗ Failed to save {$file}\n";
            $all_success = false;
        }
    } else {
        echo "  ✗ Failed to download {$file}\n";
        echo "  URL: {$url}\n";
        $all_success = false;
    }
}

echo "\n";

// Verify installation
if ($downloaded > 0) {
    echo "Verifying installation...\n\n";
    
    foreach ($required_files as $file => $url) {
        $file_path = $src_dir . '/' . $file;
        if (file_exists($file_path)) {
            $size = filesize($file_path);
            $first_line = '';
            $handle = fopen($file_path, 'r');
            if ($handle) {
                $first_line = fgets($handle);
                fclose($handle);
            }
            
            if (strpos($first_line, '<?php') === 0 && $size > 1000) {
                echo "✓ {$file} - Valid ({$size} bytes)\n";
            } else {
                echo "⚠ {$file} - May be invalid (size: {$size} bytes)\n";
            }
        } else {
            echo "✗ {$file} - NOT FOUND\n";
            $all_success = false;
        }
    }
    
    // Test class loading
    echo "\nTesting class loading...\n";
    try {
        require_once $src_dir . '/Exception.php';
        require_once $src_dir . '/SMTP.php';
        require_once $src_dir . '/PHPMailer.php';
        
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            echo "✓ PHPMailer class loaded successfully!\n";
            echo "✓ Installation complete!\n";
        } else {
            echo "✗ PHPMailer class not found after loading\n";
            $all_success = false;
        }
    } catch (Exception $e) {
        echo "✗ Error loading classes: " . $e->getMessage() . "\n";
        $all_success = false;
    }
}

if ($all_success && $downloaded === count($required_files)) {
    echo "\n✅ PHPMailer installed successfully!\n";
    echo "You can now test email at: test_email.php\n";
} else {
    echo "\n⚠ Installation incomplete. Some files may be missing.\n";
    echo "Please try again or download manually from:\n";
    echo "https://github.com/PHPMailer/PHPMailer\n";
}
?>
        </pre>
        
        <div class="info" style="margin-top: 20px;">
            <strong>Next Steps:</strong><br>
            1. <a href="test_email.php">Test Email</a><br>
            2. <a href="test_phpmailer_direct.php">Test PHPMailer Direct</a><br>
            3. <a href="check_setup.php">Check Setup</a>
        </div>
    </div>
</body>
</html>

