<?php
/**
 * Fix PHPMailer Installation - Download Missing Files
 */

set_time_limit(300);
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Fix PHPMailer</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        pre { background: #f8fafc; padding: 15px; border-radius: 8px; overflow-x: auto; }
        .success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Fix PHPMailer Installation</h1>
        <pre>
<?php

$src_dir = __DIR__ . '/vendor/phpmailer/phpmailer/src';
$required_files = [
    'PHPMailer.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/PHPMailer.php',
    'SMTP.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/SMTP.php',
    'Exception.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/Exception.php'
];

echo "Checking PHPMailer files...\n\n";

$missing_files = [];
foreach ($required_files as $file => $url) {
    $file_path = $src_dir . '/' . $file;
    if (file_exists($file_path)) {
        echo "✓ {$file} exists\n";
    } else {
        echo "✗ {$file} MISSING\n";
        $missing_files[$file] = $url;
    }
}

if (empty($missing_files)) {
    echo "\n✅ All PHPMailer files are present!\n";
    echo "You can now test email at: test_email.php\n";
} else {
    echo "\nDownloading missing files...\n\n";
    
    // Ensure directory exists
    if (!is_dir($src_dir)) {
        mkdir($src_dir, 0755, true);
        echo "✓ Created src directory\n";
    }
    
    foreach ($missing_files as $file => $url) {
        echo "Downloading {$file}...\n";
        
        $file_path = $src_dir . '/' . $file;
        
        // Try curl first
        $content = false;
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $content = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($http_code !== 200) {
                $content = false;
            }
        }
        
        // Fallback to file_get_contents
        if ($content === false) {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 30,
                    'follow_location' => true
                ]
            ]);
            $content = @file_get_contents($url, false, $context);
        }
        
        if ($content !== false && strlen($content) > 100) {
            if (file_put_contents($file_path, $content)) {
                echo "  ✓ {$file} downloaded successfully\n";
            } else {
                echo "  ✗ Failed to save {$file}\n";
            }
        } else {
            echo "  ✗ Failed to download {$file}\n";
            echo "  Manual download: {$url}\n";
            echo "  Save to: {$file_path}\n";
        }
    }
    
    echo "\n";
    
    // Verify again
    $all_ok = true;
    foreach ($required_files as $file => $url) {
        $file_path = $src_dir . '/' . $file;
        if (file_exists($file_path)) {
            echo "✓ {$file} verified\n";
        } else {
            echo "✗ {$file} still missing\n";
            $all_ok = false;
        }
    }
    
    if ($all_ok) {
        echo "\n✅ PHPMailer installation fixed!\n";
        echo "You can now test email at: test_email.php\n";
    } else {
        echo "\n⚠ Some files are still missing. Please download manually.\n";
    }
}
?>
        </pre>
        
        <div style="margin-top: 20px;">
            <a href="test_email.php" style="background: #4f46e5; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block;">Test Email</a>
            <a href="check_setup.php" style="background: #10b981; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block; margin-left: 10px;">Check Setup</a>
        </div>
    </div>
</body>
</html>
