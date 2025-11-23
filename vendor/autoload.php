<?php
/**
 * PHPMailer Autoloader - FIXED VERSION
 * Properly loads PHPMailer with namespace support
 * Checks file sizes to avoid loading placeholders
 */

// Method 1: Composer autoload (preferred)
if (file_exists(__DIR__ . '/composer/autoload_real.php')) {
    require_once __DIR__ . '/composer/autoload_real.php';
    if (class_exists('ComposerAutoloaderInit')) {
        $loader = ComposerAutoloaderInit::getLoader();
        if (class_exists('PHPMailer\PHPMailer\PHPMailer', false)) {
            return;
        }
    }
}

// Method 2: Manual PHPMailer installation - Load all required files in correct order
$phpmailer_path = __DIR__ . '/phpmailer/phpmailer/src/';
$exception_file = $phpmailer_path . 'Exception.php';
$smtp_file = $phpmailer_path . 'SMTP.php';
$phpmailer_file = $phpmailer_path . 'PHPMailer.php';

// Check if PHPMailer files exist and are real (not placeholders - must be > 10KB)
if (file_exists($phpmailer_file) && filesize($phpmailer_file) > 10000) {
    // Load files in correct order (dependencies first)
    if (file_exists($exception_file) && filesize($exception_file) > 500) {
        require_once $exception_file;
    }
    
    if (file_exists($smtp_file) && filesize($smtp_file) > 5000) {
        require_once $smtp_file;
    }
    
    // Load PHPMailer.php last
    require_once $phpmailer_file;
    
    // Verify the class exists after loading
    if (class_exists('PHPMailer\PHPMailer\PHPMailer', false)) {
        return;
    }
}

// PHPMailer not found or invalid - this is okay, system will use fallback
?>
