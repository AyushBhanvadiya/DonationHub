<?php
// ======= CONFIGURATION =======
// Rename this file to config.php and fill in your credentials.

// Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'donation_db');

// Razorpay Test Keys (get from https://dashboard.razorpay.com/)
define('RAZORPAY_KEY_ID', 'rzp_test_XXXXXXXXXXXXXX');
define('RAZORPAY_KEY_SECRET', 'your_test_key_secret');


// App
define('APP_NAME', 'Donation System');
define('BASE_URL', 'http://localhost/donation-system-with-admin-webhook'); // no trailing slash

// Email for contact form fallback
define('SUPPORT_EMAIL', 'support@example.com');

// Admin email for notifications
define('ADMIN_EMAIL', 'kartiksangada007@gmail.com');


// Email Configuration - Choose one method:

// Email Configuration - Gmail SMTP (Primary Method)
// This uses Gmail SMTP with PHPMailer for reliable email delivery
define('USE_GMAIL_SMTP', TRUE); // set true to enable Gmail SMTP
define('GMAIL_USER', 'kartiksangada007@gmail.com'); // Your Gmail address
define('GMAIL_PASS', 'wwlaliyokdamazaf'); // Gmail App Password (16 characters, no spaces)

// Custom SMTP (Backup Method - uses same Gmail credentials)
// This is a backup if Gmail SMTP method fails
define('USE_SMTP', TRUE); // set true to enable
define('SMTP_HOST', 'smtp.gmail.com'); // Must be smtp.gmail.com (not www.gmail.com)
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls'); // 'tls' for port 587, 'ssl' for port 465
define('SMTP_USER', 'kartiksangada007@gmail.com');
define('SMTP_PASS', 'wwlaliyokdamazaf'); // Same as GMAIL_PASS
define('SMTP_FROM', 'kartiksangada007@gmail.com');
define('SMTP_FROM_NAME', 'DonationHub');

// Note: If both are false, system will use PHP mail() as fallback
?>
