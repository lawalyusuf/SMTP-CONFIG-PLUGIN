# WordPress SMTP Config Plugin

Easily send WordPress emails via SMTP using wp-config or environment variables.

**Author:** Lawal Yusuf  
**Version:** 1.0

---

## Plugin Assets

### Banner

![Plugin Banner](assets/banner-1544x500.png)

## Features

- Works automatically as a **Must-Use Plugin** (`mu-plugins`), no activation needed.
- Supports environment variables via `.env` (with [vlucas/phpdotenv](https://github.com/vlucas/phpdotenv)).
- Supports common SMTP providers (Mailtrap, Gmail, SendGrid, Outlook, etc.).
- Debugging enabled → errors logged to `wp-content/debug.log`.

---

## Installation

1. Copy the plugin file (smtp-config.php) into:

   wp-content/mu-plugins/smtp-config.php

WordPress will load it automatically. No need to activate from the Admin.

2. Configure SMTP credentials either:

- Directly in `wp-config.php` (Basic setup), or
- Using `.env` (Recommended for security).

---

## Option 1 — Basic Setup (without `.env`)

Add the following to your **`wp-config.php`**:

```php

// --- SMTP Config ---
define('SMTP_HOST', 'smtp.mailtrap.io');
define('SMTP_PORT', 2525);
define('SMTP_USER', 'your-username');
define('SMTP_PASS', 'your-password');
define('SMTP_SECURE', 'tls'); // empty, 'ssl', or 'tls'
define('SMTP_FROM_EMAIL', 'wordpress@yourdomain.com');
define('SMTP_FROM_NAME', 'Your Website Name');

```

## Option 2 — Setup with .env (Recommended)

1. Install phpdotenv

Run this inside your project directory:

```php

composer require vlucas/phpdotenv

```

2. Create a .env file in your WordPress root:

```php

# SMTP Config

SMTP_HOST=sandbox.smtp.mailtrap.io
SMTP_PORT=2525
SMTP_USER=your-username
SMTP_PASS=your-password
SMTP_SECURE=tls
SMTP_FROM_EMAIL=wordpress@yourdomain.com
SMTP_FROM_NAME=Your Website Name

```

3. Load .env in wp-config.php

   ```php

   // Load environment variables if available
   if ( file_exists(**DIR** . '/vendor/autoload.php') ) {
   require_once **DIR** . '/vendor/autoload.php';
   $dotenv = Dotenv\Dotenv::createImmutable(**DIR**);
   $dotenv->safeLoad();
   }

   // --- SMTP Config ---
   define('SMTP_HOST', $\_ENV['SMTP_HOST']);
   define('SMTP_PORT', $\_ENV['SMTP_PORT']);
   define('SMTP_USER', $\_ENV['SMTP_USER']);
   define('SMTP_PASS', $\_ENV['SMTP_PASS']);
   define('SMTP_SECURE', $\_ENV['SMTP_SECURE']);
   define('SMTP_FROM_EMAIL', $\_ENV['SMTP_FROM_EMAIL']);
   define('SMTP_FROM_NAME', $\_ENV['SMTP_FROM_NAME']);

   ```

## Testing

- Install WP Mail Logging plugin to log outgoing emails.

- Trigger an email (e.g. WordPress password reset, Contact Form 7 submission).

- Check the logs in WP Admin → Tools → Mail Log.

## Troubleshooting

- "SMTP Error: Could not connect to SMTP host"
  Ensure OpenSSL is enabled in PHP (php -m | grep openssl).

- Emails still not sending
  Check firewall rules, SMTP port, or try alternative ports (587, 465, 2525).

- Gmail users
  Generate an App Password and use it instead of your main Gmail password.

## License

- MIT – free to use, modify, and distribute. See [LICENSE](./LICENSE) for details.
