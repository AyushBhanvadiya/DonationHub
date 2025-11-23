<?php
require_once __DIR__ . '/../../config.php';

/**
 * Enhanced Email Helper with multiple API support
 * Supports: Gmail SMTP, PHPMailer, and fallback PHP mail()
 */
function send_app_mail(string $to, string $subject, string $message, string $toName = ''): bool {
    // Try Gmail SMTP first (if configured)
    if (defined('USE_GMAIL_SMTP') && USE_GMAIL_SMTP) {
        $result = send_via_gmail_smtp($to, $subject, $message, $toName);
        if ($result) return true;
    }
    
    // Try PHPMailer via Composer if available and USE_SMTP is true
    if (defined('USE_SMTP') && USE_SMTP) {
        $result = send_via_phpmailer($to, $subject, $message, $toName);
        if ($result) return true;
    }
    
    // Fallback to PHP mail() - DISABLED (doesn't work without SMTP)
    error_log("All email methods failed. Cannot send email without SMTP configuration.");
    return false;
}

/**
 * Send email via Gmail SMTP using PHPMailer
 */
function send_via_gmail_smtp(string $to, string $subject, string $message, string $toName = ''): bool {
    if (!defined('GMAIL_USER') || !defined('GMAIL_PASS')) {
        error_log("Gmail credentials not defined");
        return false;
    }
    
    // Remove spaces from Gmail password
    $gmail_pass = str_replace(' ', '', trim(GMAIL_PASS));
    $gmail_user = trim(GMAIL_USER);
    
    // Check if PHPMailer is available
    $autoload_path = __DIR__ . '/../../vendor/autoload.php';
    if (!file_exists($autoload_path)) {
        error_log("PHPMailer autoload not found. Skipping Gmail SMTP.");
        return false;
    }
    
    try {
        // Load autoloader
        require_once $autoload_path;
        
        // If class still doesn't exist, load files directly
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer', false)) {
            $phpmailer_path = __DIR__ . '/../../vendor/phpmailer/phpmailer/src/';
            
            // Load in correct order with size checks (avoid placeholders)
            if (file_exists($phpmailer_path . 'Exception.php') && filesize($phpmailer_path . 'Exception.php') > 500) {
                require_once $phpmailer_path . 'Exception.php';
            }
            if (file_exists($phpmailer_path . 'SMTP.php') && filesize($phpmailer_path . 'SMTP.php') > 5000) {
                require_once $phpmailer_path . 'SMTP.php';
            }
            if (file_exists($phpmailer_path . 'PHPMailer.php') && filesize($phpmailer_path . 'PHPMailer.php') > 10000) {
                require_once $phpmailer_path . 'PHPMailer.php';
            }
        }
        
        // Check if PHPMailer class exists after loading
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer', false)) {
            error_log("PHPMailer class not found after loading. Files may be corrupted or incomplete.");
            $phpmailer_file = __DIR__ . '/../../vendor/phpmailer/phpmailer/src/PHPMailer.php';
            if (file_exists($phpmailer_file)) {
                error_log("PHPMailer.php size: " . filesize($phpmailer_file) . " bytes (should be > 100KB)");
            }
            return false;
        }
        
        // Create PHPMailer instance
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $gmail_user;
        $mail->Password = $gmail_pass;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        $mail->SMTPDebug = 0; // Set to 2 for detailed debugging
        $mail->setFrom($gmail_user, defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'DonationHub');
        $mail->addAddress($to, $toName ?: $to);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message);
        $mail->isHTML(false);
        
        $result = $mail->send();
        if ($result) {
            error_log("Gmail email sent successfully via PHPMailer to: {$to}");
        } else {
            error_log("Gmail email failed via PHPMailer: " . $mail->ErrorInfo);
        }
        return $result;
    } catch (Exception $e) {
        error_log("Gmail SMTP Error (PHPMailer): " . $e->getMessage());
        error_log("Error trace: " . $e->getTraceAsString());
        return false;
    } catch (Throwable $e) {
        error_log("Gmail SMTP Error (PHPMailer): " . $e->getMessage());
        error_log("Error trace: " . $e->getTraceAsString());
        return false;
    }
}

/**
 * Send email via PHPMailer with custom SMTP
 */
function send_via_phpmailer(string $to, string $subject, string $message, string $toName = ''): bool {
    // Fix common SMTP_HOST errors
    $smtp_host = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
    if ($smtp_host === 'www.gmail.com') {
        $smtp_host = 'smtp.gmail.com';
        error_log("Fixed SMTP_HOST: changed www.gmail.com to smtp.gmail.com");
    }
    
    // Check if autoload exists
    $autoload_paths = [
        __DIR__ . '/../../vendor/autoload.php',
        __DIR__ . '/../../vendor/composer/autoload_real.php'
    ];
    
    $autoload_found = false;
    $autoload_path = null;
    
    foreach ($autoload_paths as $path) {
        if (file_exists($path)) {
            $autoload_path = $path;
            $autoload_found = true;
            break;
        }
    }
    
    if (!$autoload_found) {
        error_log("PHPMailer autoload not found. Please install PHPMailer.");
        return false;
    }
    
    try {
        require_once $autoload_path;
        
        // Try loading files directly if class doesn't exist
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer', false)) {
            $phpmailer_path = __DIR__ . '/../../vendor/phpmailer/phpmailer/src/';
            
            // Load in correct order with size checks
            if (file_exists($phpmailer_path . 'Exception.php') && filesize($phpmailer_path . 'Exception.php') > 500) {
                require_once $phpmailer_path . 'Exception.php';
            }
            if (file_exists($phpmailer_path . 'SMTP.php') && filesize($phpmailer_path . 'SMTP.php') > 5000) {
                require_once $phpmailer_path . 'SMTP.php';
            }
            if (file_exists($phpmailer_path . 'PHPMailer.php') && filesize($phpmailer_path . 'PHPMailer.php') > 10000) {
                require_once $phpmailer_path . 'PHPMailer.php';
            }
        }
        
        // Verify PHPMailer class exists
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer', false)) {
            error_log("PHPMailer class not found. PHPMailer may not be properly installed.");
            return false;
        }
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $smtp_host;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        
        // Remove spaces from password
        $smtp_pass = str_replace(' ', '', trim(SMTP_PASS));
        $mail->Password = $smtp_pass;
        
        if (SMTP_SECURE === 'ssl') {
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = SMTP_PORT ?: 465;
        } else {
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT ?: 587;
        }
        
        $mail->CharSet = 'UTF-8';
        $mail->SMTPDebug = 0; // Set to 2 for debugging
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($to, $toName ?: $to);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = strip_tags($message);
        $mail->isHTML(false);
        
        $result = $mail->send();
        if ($result) {
            error_log("Email sent successfully via PHPMailer to: {$to}");
        } else {
            error_log("PHPMailer send failed: " . $mail->ErrorInfo);
        }
        return $result;
    } catch (Throwable $e) {
        error_log("PHPMailer Error: " . $e->getMessage());
        error_log("PHPMailer Trace: " . $e->getTraceAsString());
        return false;
    }
}

/**
 * Fallback: Send email via PHP mail() function
 * NOTE: This usually doesn't work without proper SMTP configuration
 */
function send_via_php_mail(string $to, string $subject, string $message, string $toName = ''): bool {
    // Don't use PHP mail() as it requires local SMTP server
    // This will fail on most systems
    error_log("PHP mail() function called but not configured. Use SMTP instead.");
    return false;
}

/**
 * Send OTP email with enhanced formatting
 */
function send_otp_email(string $to, string $name, string $otp): bool {
    $subject = 'Email Verification OTP - DonationHub';
    $message = "Hi {$name},\r\n\r\n";
    $message .= "Your OTP for email verification is: {$otp}\r\n\r\n";
    $message .= "This OTP will expire in 10 minutes.\r\n\r\n";
    $message .= "If you didn't request this, please ignore this email.\r\n\r\n";
    $message .= "Thanks,\r\nDonationHub Team";
    
    $result = send_app_mail($to, $subject, $message, $name);
    
    // Log the result for debugging
    if ($result) {
        error_log("OTP email sent successfully to: {$to}");
    } else {
        error_log("Failed to send OTP email to: {$to}");
    }
    
    return $result;
}
?>
