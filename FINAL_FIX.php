<?php
/**
 * FINAL FIX - Downloads real PHPMailer files and tests
 */

set_time_limit(300);
error_reporting(E_ALL);
ini_set('display_errors', 1);

$src_dir = __DIR__ . '/vendor/phpmailer/phpmailer/src';
$files = [
    'Exception.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/Exception.php',
    'SMTP.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/SMTP.php',
    'PHPMailer.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/PHPMailer.php'
];

// Ensure directory exists
if (!is_dir($src_dir)) {
    mkdir($src_dir, 0755, true);
}

echo "<h1>Downloading Real PHPMailer Files</h1><pre>";

foreach ($files as $file => $url) {
    $file_path = $src_dir . '/' . $file;
    echo "Downloading {$file}...\n";
    
    // Delete placeholder if exists
    if (file_exists($file_path) && filesize($file_path) < 2000) {
        unlink($file_path);
    }
    
    // Download
    $content = @file_get_contents($url);
    if ($content && strlen($content) > 1000) {
        file_put_contents($file_path, $content);
        echo "✓ {$file} downloaded (" . filesize($file_path) . " bytes)\n";
    } else {
        // Try curl
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $content = curl_exec($ch);
            curl_close($ch);
            
            if ($content && strlen($content) > 1000) {
                file_put_contents($file_path, $content);
                echo "✓ {$file} downloaded via cURL (" . filesize($file_path) . " bytes)\n";
            } else {
                echo "✗ {$file} download failed\n";
            }
        } else {
            echo "✗ {$file} download failed (no cURL)\n";
        }
    }
}

echo "\nVerifying files...\n";
foreach ($files as $file => $url) {
    $file_path = $src_dir . '/' . $file;
    if (file_exists($file_path) && filesize($file_path) > 1000) {
        echo "✓ {$file} - OK\n";
    } else {
        echo "✗ {$file} - INVALID\n";
    }
}

echo "\nTesting class loading...\n";
require_once $src_dir . '/Exception.php';
require_once $src_dir . '/SMTP.php';
require_once $src_dir . '/PHPMailer.php';

if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "✓ PHPMailer class loaded!\n";
    echo "\n✅ SUCCESS! PHPMailer is now installed correctly.\n";
    echo "Test at: test_email.php\n";
} else {
    echo "✗ PHPMailer class still not found\n";
}

echo "</pre>";
?>

