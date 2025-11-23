# 🔧 Fix Email Error - Step by Step

## Current Status
- ✅ PHPMailer files are installed (PHPMailer.php, SMTP.php, Exception.php)
- ✅ Configuration is correct
- ❌ Email sending is failing

## Debug Steps

### Step 1: Test with Debug Mode
Visit: `http://localhost/donation-system-with-admin-webhook/test_email_debug.php`

This will show:
- Which files exist
- If PHPMailer class loads
- Configuration status
- Detailed error messages

### Step 2: Check Error Logs
Check your XAMPP error log:
```
D:\xampp\apache\logs\error.log
```

Look for:
- "PHPMailer Debug:" messages
- "Gmail email failed" messages
- Connection errors
- Authentication errors

### Step 3: Common Issues & Fixes

#### Issue 1: "Authentication failed"
**Cause:** Wrong Gmail App Password
**Fix:**
1. Go to: https://myaccount.google.com/apppasswords
2. Generate a new App Password for "Mail"
3. Copy the 16-character password (no spaces)
4. Update `GMAIL_PASS` in `config.php`

#### Issue 2: "Connection timeout"
**Cause:** Firewall blocking port 587
**Fix:**
1. Check Windows Firewall
2. Allow XAMPP/Apache through firewall
3. Try port 465 with SSL instead

#### Issue 3: "PHPMailer class not found"
**Cause:** Autoload not working
**Fix:**
1. Check if `vendor/autoload.php` exists
2. Check if `vendor/phpmailer/phpmailer/src/PHPMailer.php` exists
3. Run `fix_phpmailer.php` to verify installation

#### Issue 4: "SMTP connect() failed"
**Cause:** Gmail blocking connection
**Fix:**
1. Make sure "Less secure app access" is enabled (if using regular password)
2. Use App Password instead (recommended)
3. Check if 2-Step Verification is enabled

## Quick Test

1. Visit: `test_email_debug.php`
2. Enter your email
3. Click "Send Test OTP Email"
4. Check the debug output
5. Check error logs for details

## Still Not Working?

1. Check Gmail App Password is correct
2. Verify port 587 is not blocked
3. Check error logs for specific error message
4. Try using port 465 with SSL (change SMTP_SECURE to 'ssl' and SMTP_PORT to 465)

