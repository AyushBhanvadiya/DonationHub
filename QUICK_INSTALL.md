# Quick Installation Guide - Fix OTP Email Issue

## Step 1: Install PHPMailer (REQUIRED)

### Option A: Using Composer (Recommended)

1. Open Command Prompt or PowerShell in your project folder:
   ```
   D:\xampp\htdocs\donation-system-with-admin-webhook
   ```

2. Run this command:
   ```bash
   composer require phpmailer/phpmailer
   ```

### Option B: Automatic Installation

1. Open your browser and go to:
   ```
   http://localhost/donation-system-with-admin-webhook/install_phpmailer.php
   ```

2. Follow the on-screen instructions

### Option C: Manual Download

1. Download PHPMailer: https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip
2. Extract to: `vendor/phpmailer/phpmailer/`
3. The autoloader is already set up in `vendor/autoload.php`

## Step 2: Test Email Configuration

1. Open your browser and go to:
   ```
   http://localhost/donation-system-with-admin-webhook/test_email.php
   ```

2. Enter your email address and click "Send Test OTP Email"

3. Check your inbox (and spam folder) for the test email

## Step 3: Verify Configuration

Your `config.php` should have:
```php
define('USE_GMAIL_SMTP', TRUE);
define('GMAIL_USER', 'kartiksangada007@gmail.com');
define('GMAIL_PASS', 'wwlaliyokdamazaf'); // No spaces

// OR use custom SMTP:
define('USE_SMTP', TRUE);
define('SMTP_HOST', 'smtp.gmail.com'); // NOT www.gmail.com
define('SMTP_USER', 'kartiksangada007@gmail.com');
define('SMTP_PASS', 'wwlaliyokdamazaf');
```

## Common Issues & Solutions

### Issue 1: "PHPMailer not found"
**Solution:** Install PHPMailer using Step 1 above

### Issue 2: "Authentication failed"
**Solution:** 
- Make sure you're using Gmail App Password (not regular password)
- Generate new App Password: Google Account → Security → App passwords
- Remove all spaces from the password

### Issue 3: "Connection timeout"
**Solution:**
- Check if your firewall allows port 587
- Make sure XAMPP/your server allows outbound connections
- Try using port 465 with SSL instead

### Issue 4: Emails go to spam
**Solution:**
- This is normal for test emails
- Check spam/junk folder
- Mark as "Not Spam" to improve deliverability

## Verification Checklist

- [ ] PHPMailer installed (check if `vendor/phpmailer/phpmailer/` exists)
- [ ] Gmail App Password is correct (16 characters, no spaces)
- [ ] SMTP_HOST is `smtp.gmail.com` (not www.gmail.com)
- [ ] Test email sent successfully (use test_email.php)
- [ ] OTP email received during registration

## Need Help?

1. Check server error logs: `xampp/apache/logs/error.log`
2. Use test_email.php to diagnose issues
3. Check error_log() messages in PHP logs

