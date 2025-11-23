# Install PHPMailer for Email Functionality

## Quick Installation

To enable Gmail SMTP email sending, you need to install PHPMailer.

### Option 1: Using Composer (Recommended)

1. Open terminal/command prompt in your project root directory
2. Run this command:
   ```bash
   composer require phpmailer/phpmailer
   ```

### Option 2: Manual Installation

1. Download PHPMailer from: https://github.com/PHPMailer/PHPMailer
2. Extract it to a `vendor` folder in your project root
3. The structure should be: `vendor/phpmailer/phpmailer/`

### After Installation

Once PHPMailer is installed, the email system will automatically use it for sending OTP emails and other notifications.

### Verify Installation

Check if `vendor/autoload.php` exists in your project root. If it does, PHPMailer is installed correctly.

### Troubleshooting

If emails still don't send:
1. Check server error logs for email errors
2. Verify Gmail App Password is correct (no spaces)
3. Make sure `USE_GMAIL_SMTP` is set to `true` in `config.php`
4. Check if your server allows outbound SMTP connections on port 587

