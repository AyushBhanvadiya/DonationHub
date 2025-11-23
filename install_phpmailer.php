<?php
/**
 * PHPMailer Installation Script
 * Run this file once to install PHPMailer
 */

echo "<h1>PHPMailer Installation</h1>";
echo "<pre>";

// Check if composer is available
$composer_available = false;
$output = [];
$return_var = 0;

// Try to run composer
exec('composer --version 2>&1', $output, $return_var);
if ($return_var === 0) {
    $composer_available = true;
    echo "✓ Composer is available\n\n";
} else {
    echo "✗ Composer is not available\n";
    echo "Please install Composer first from: https://getcomposer.org/\n\n";
}

if ($composer_available) {
    echo "Installing PHPMailer...\n";
    echo "Running: composer require phpmailer/phpmailer\n\n";
    
    // Change to project directory
    chdir(__DIR__);
    
    // Run composer require
    exec('composer require phpmailer/phpmailer 2>&1', $output, $return_var);
    
    foreach ($output as $line) {
        echo $line . "\n";
    }
    
    if ($return_var === 0) {
        echo "\n✓ PHPMailer installed successfully!\n";
        echo "You can now delete this file (install_phpmailer.php)\n";
    } else {
        echo "\n✗ Installation failed. Please run manually:\n";
        echo "composer require phpmailer/phpmailer\n";
    }
} else {
    echo "\n=== Manual Installation ===\n\n";
    echo "Option 1: Install Composer and run:\n";
    echo "  composer require phpmailer/phpmailer\n\n";
    echo "Option 2: Download PHPMailer manually:\n";
    echo "  1. Download from: https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip\n";
    echo "  2. Extract to: vendor/phpmailer/phpmailer/\n";
    echo "  3. Create vendor/autoload.php with:\n";
    echo "     require_once __DIR__ . '/phpmailer/phpmailer/src/PHPMailer.php';\n";
    echo "     require_once __DIR__ . '/phpmailer/phpmailer/src/SMTP.php';\n";
    echo "     require_once __DIR__ . '/phpmailer/phpmailer/src/Exception.php';\n";
}

echo "</pre>";
?>

