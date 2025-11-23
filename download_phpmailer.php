<?php
/**
 * Download and Install PHPMailer Manually
 * This script downloads PHPMailer from GitHub and installs it
 */

set_time_limit(300); // 5 minutes timeout
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html>
<head>
    <title>PHPMailer Installation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        pre { background: #f8fafc; padding: 15px; border-radius: 8px; overflow-x: auto; }
        .success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .info { background: #eff6ff; color: #1e40af; padding: 15px; border-radius: 8px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 PHPMailer Installation</h1>
        <pre>
<?php

$vendor_dir = __DIR__ . '/vendor';
$phpmailer_dir = $vendor_dir . '/phpmailer/phpmailer';
$src_dir = $phpmailer_dir . '/src';

// Create directories
if (!is_dir($vendor_dir)) {
    mkdir($vendor_dir, 0755, true);
    echo "✓ Created vendor directory\n";
}
if (!is_dir($phpmailer_dir)) {
    mkdir($phpmailer_dir, 0755, true);
    echo "✓ Created phpmailer directory\n";
}
if (!is_dir($src_dir)) {
    mkdir($src_dir, 0755, true);
    echo "✓ Created src directory\n";
}

echo "\nDownloading PHPMailer from GitHub...\n\n";

// Download PHPMailer zip file
$zip_url = 'https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip';
$zip_file = __DIR__ . '/phpmailer_temp.zip';

// Use curl if available, otherwise file_get_contents
$zip_content = false;

if (function_exists('curl_init')) {
    echo "Using cURL to download...\n";
    $ch = curl_init($zip_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    $zip_content = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200) {
        $zip_content = false;
        echo "✗ Download failed with HTTP code: {$http_code}\n";
    }
}

if ($zip_content === false) {
    echo "Trying file_get_contents...\n";
    $context = stream_context_create([
        'http' => [
            'timeout' => 60,
            'follow_location' => true
        ]
    ]);
    $zip_content = @file_get_contents($zip_url, false, $context);
}

if ($zip_content === false || strlen($zip_content) < 1000) {
    echo "✗ Failed to download PHPMailer\n\n";
    echo "=== MANUAL INSTALLATION ===\n\n";
    echo "Please download manually:\n";
    echo "1. Visit: https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip\n";
    echo "2. Download and extract the zip file\n";
    echo "3. Copy the 'src' folder from PHPMailer-master/src/ to:\n";
    echo "   vendor/phpmailer/phpmailer/src/\n";
    echo "4. You should have these files:\n";
    echo "   - vendor/phpmailer/phpmailer/src/PHPMailer.php\n";
    echo "   - vendor/phpmailer/phpmailer/src/SMTP.php\n";
    echo "   - vendor/phpmailer/phpmailer/src/Exception.php\n";
    exit;
}

// Save zip file
file_put_contents($zip_file, $zip_content);
$file_size = filesize($zip_file);
echo "✓ Downloaded successfully ({$file_size} bytes)\n\n";

// Extract zip file
if (class_exists('ZipArchive')) {
    echo "Extracting files...\n";
    
    $zip = new ZipArchive;
    if ($zip->open($zip_file) === TRUE) {
        // Extract to temp directory first
        $temp_dir = __DIR__ . '/phpmailer_temp';
        if (!is_dir($temp_dir)) {
            mkdir($temp_dir, 0755, true);
        }
        
        $zip->extractTo($temp_dir);
        $zip->close();
        
        echo "✓ Files extracted\n\n";
        
        // Move src directory to correct location
        $extracted_src = $temp_dir . '/PHPMailer-master/src';
        if (is_dir($extracted_src)) {
            echo "Copying files to vendor/phpmailer/phpmailer/src/...\n";
            
            // Copy all files from src
            $files = scandir($extracted_src);
            $copied = 0;
            foreach ($files as $file) {
                if ($file != '.' && $file != '..') {
                    $src_file = $extracted_src . '/' . $file;
                    $dst_file = $src_dir . '/' . $file;
                    
                    if (is_dir($src_file)) {
                        // Skip directories for now, just copy PHP files
                        continue;
                    }
                    
                    if (copy($src_file, $dst_file)) {
                        $copied++;
                        echo "  ✓ Copied: {$file}\n";
                    } else {
                        echo "  ✗ Failed: {$file}\n";
                    }
                }
            }
            
            echo "\n✓ Copied {$copied} files\n\n";
            
            // Cleanup
            delete_directory($temp_dir);
            unlink($zip_file);
            
            // Verify installation
            $required_files = ['PHPMailer.php', 'SMTP.php', 'Exception.php'];
            $all_ok = true;
            foreach ($required_files as $file) {
                if (file_exists($src_dir . '/' . $file)) {
                    echo "✓ {$file} exists\n";
                } else {
                    echo "✗ {$file} MISSING\n";
                    $all_ok = false;
                }
            }
            
            if ($all_ok) {
                echo "\n✅ PHPMailer installed successfully!\n";
                echo "Location: vendor/phpmailer/phpmailer/src/\n";
                echo "\nYou can now test email at: test_email.php\n";
            } else {
                echo "\n⚠ Some files are missing. Please check the installation.\n";
            }
        } else {
            echo "✗ Extracted directory structure unexpected\n";
            echo "Expected: {$extracted_src}\n";
        }
    } else {
        echo "✗ Failed to extract zip file\n";
    }
} else {
    echo "✗ ZipArchive class not available\n";
    echo "Please extract manually: {$zip_file}\n";
    echo "Extract to: vendor/phpmailer/phpmailer/src/\n";
}

function copy_directory($src, $dst) {
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    $files = scandir($src);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $src_file = $src . '/' . $file;
            $dst_file = $dst . '/' . $file;
            if (is_dir($src_file)) {
                copy_directory($src_file, $dst_file);
            } else {
                copy($src_file, $dst_file);
            }
        }
    }
}

function delete_directory($dir) {
    if (!is_dir($dir)) return;
    $files = array_diff(scandir($dir), array('.', '..'));
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        is_dir($path) ? delete_directory($path) : unlink($path);
    }
    rmdir($dir);
}
?>
        </pre>
        
        <div class="info">
            <strong>Next Steps:</strong><br>
            1. <a href="test_email.php">Test Email Configuration</a><br>
            2. <a href="check_setup.php">Check Setup Status</a><br>
            3. <a href="register.php">Test Registration</a>
        </div>
    </div>
</body>
</html>
