# 🚀 Complete Setup Guide - OTP Email Fix

## ✅ What Has Been Fixed

1. ✓ **SMTP_HOST corrected** - Changed from `www.gmail.com` to `smtp.gmail.com`
2. ✓ **Password handling** - Automatically removes spaces from Gmail passwords
3. ✓ **Error logging** - Enhanced logging for debugging email issues
4. ✓ **Multiple email methods** - Gmail SMTP, Custom SMTP, and PHP mail() fallback
5. ✓ **Test email page** - Created `test_email.php` for testing

## 📦 Step 1: Install PHPMailer (REQUIRED)

### Easy Method - Automatic Download:

1. Open your browser and visit:
   ```
   http://localhost/donation-system-with-admin-webhook/download_phpmailer.php
   ```

2. The script will automatically download and install PHPMailer

3. Wait for "✓ PHPMailer installed successfully!" message

### Alternative - Manual Installation:

1. Download PHPMailer: https://github.com/PHPMailer/PHPMailer/archive/refs/heads/master.zip

2. Extract the zip file

3. Copy the `src` folder from `PHPMailer-master/src/` to:
   ```
   vendor/phpmailer/phpmailer/src/
   ```

4. You should have these files:
   - `vendor/phpmailer/phpmailer/src/PHPMailer.php`
   - `vendor/phpmailer/phpmailer/src/SMTP.php`
   - `vendor/phpmailer/phpmailer/src/Exception.php`

## 🧪 Step 2: Test Email Configuration

1. Open your browser and visit:
   ```
   http://localhost/donation-system-with-admin-webhook/test_email.php
   ```

2. Enter your email address

3. Click "Send Test OTP Email"

4. Check your inbox (and spam folder)

5. If successful, you'll see a green success message with the OTP

## ✅ Step 3: Verify Configuration

Your `config.php` is already configured correctly:
- ✓ USE_GMAIL_SMTP = TRUE
- ✓ GMAIL_USER = kartiksangada007@gmail.com
- ✓ GMAIL_PASS = wwlaliyokdamazaf (no spaces)
- ✓ SMTP_HOST = smtp.gmail.com (fixed from www.gmail.com)

## 🔍 Troubleshooting

### If test email fails:

1. **Check Gmail App Password:**
   - Go to: https://myaccount.google.com/apppasswords
   - Generate a new App Password for "Mail"
   - Copy the 16-character password (remove spaces)
   - Update `GMAIL_PASS` in `config.php`

2. **Check Server Logs:**
   - XAMPP: `xampp/apache/logs/error.log`
   - Look for email-related errors

3. **Enable Debug Mode:**
   - In `assets/php/mail_helper.php`, change:
   - `$mail->SMTPDebug = 0;` to `$mail->SMTPDebug = 2;`
   - This will show detailed connection info

4. **Check Firewall:**
   - Make sure port 587 is not blocked
   - XAMPP should allow outbound connections

### Common Error Messages:

- **"PHPMailer not found"** → Install PHPMailer (Step 1)
- **"Authentication failed"** → Check Gmail App Password
- **"Connection timeout"** → Check firewall/port 587
- **"Could not instantiate mail function"** → PHP mail() not configured

## ✨ After Installation

Once PHPMailer is installed and test email works:

1. ✓ Delete `download_phpmailer.php` (optional)
2. ✓ Delete `install_phpmailer.php` (optional)
3. ✓ Keep `test_email.php` for future testing
4. ✓ OTP emails will now work during registration!

## 🎯 Quick Checklist

- [ ] PHPMailer installed (check `vendor/phpmailer/phpmailer/src/PHPMailer.php` exists)
- [ ] Test email sent successfully
- [ ] OTP email received during registration
- [ ] Admin notification email received

## 📞 Need More Help?

1. Use `test_email.php` to diagnose issues
2. Check error logs for detailed error messages
3. Verify Gmail App Password is correct
4. Make sure PHPMailer files are in correct location

---

**Everything is now set up!** Just install PHPMailer and test. 🎉

