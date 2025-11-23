# Email Setup Guide for DonationHub

## Overview
The system supports multiple email sending methods. Choose the one that works best for you.

## Option 1: Gmail SMTP (Recommended for Quick Setup)

### Steps:
1. Open `config.php`
2. Set `USE_GMAIL_SMTP` to `true`
3. Set `GMAIL_USER` to your Gmail address (e.g., `your-email@gmail.com`)
4. Set `GMAIL_PASS` to your Gmail App Password (NOT your regular password)

### How to Get Gmail App Password:
1. Go to your Google Account settings
2. Enable 2-Step Verification (if not already enabled)
3. Go to Security → App passwords
4. Generate a new app password for "Mail"
5. Copy the 16-character password and use it in `GMAIL_PASS`

### Example Configuration:
```php
define('USE_GMAIL_SMTP', true);
define('GMAIL_USER', 'your-email@gmail.com');
define('GMAIL_PASS', 'abcd efgh ijkl mnop'); // 16-char app password
```

## Option 2: Custom SMTP (PHPMailer)

### Steps:
1. Install PHPMailer via Composer:
   ```bash
   composer require phpmailer/phpmailer
   ```
2. Open `config.php`
3. Set `USE_SMTP` to `true`
4. Fill in your SMTP credentials:
   - `SMTP_HOST`: Your SMTP server (e.g., `smtp.gmail.com`, `smtp.outlook.com`)
   - `SMTP_PORT`: Usually 587 for TLS or 465 for SSL
   - `SMTP_SECURE`: `'tls'` or `'ssl'`
   - `SMTP_USER`: Your email username
   - `SMTP_PASS`: Your email password or app password
   - `SMTP_FROM`: The "from" email address
   - `SMTP_FROM_NAME`: The display name

### Example Configuration:
```php
define('USE_SMTP', true);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM', 'your-email@gmail.com');
define('SMTP_FROM_NAME', 'DonationHub');
```

## Option 3: PHP mail() Function (Fallback)

If both `USE_GMAIL_SMTP` and `USE_SMTP` are `false`, the system will use PHP's built-in `mail()` function. This is the simplest but least reliable option and may not work on all servers.

## Testing Email

After configuration, test by:
1. Registering a new user
2. Check if OTP email is received
3. Check server error logs if emails are not being sent

## Troubleshooting

### Emails Not Sending?
1. Check server error logs for email errors
2. Verify SMTP credentials are correct
3. Check if your server allows outbound SMTP connections
4. For Gmail: Make sure you're using App Password, not regular password
5. Check firewall settings

### Common Issues:
- **"Authentication failed"**: Wrong password or need to use App Password
- **"Connection timeout"**: Firewall blocking SMTP port
- **"Could not instantiate mail function"**: PHP mail() not configured on server

## Security Notes

- Never commit your email passwords to version control
- Use App Passwords instead of regular passwords
- Consider using environment variables for sensitive credentials
- Keep your `config.php` file secure and not publicly accessible

