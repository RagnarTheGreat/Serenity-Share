# QR Code Feature Setup

## For Drag-and-Drop Installation (Recommended)

The QR code feature requires the `vendor` directory to be present. **The `vendor` directory is included in the GitHub repository**, so if you download all files, it should work immediately.

### Steps:
1. Download the **entire repository** from GitHub (make sure to include the `vendor` folder)
2. Upload all files to your server (e.g., `/var/www/html` or your web root)
3. That's it! QR codes should work immediately.

### Verify Installation:
Visit `check_qr_setup.php` in your browser to verify everything is set up correctly.

## If QR Codes Don't Work

### Check 1: Is the vendor folder present?
```bash
ls -la vendor/autoload.php
```
If this file doesn't exist, the `vendor` folder is missing.

### Check 2: Visit the diagnostic page
Open `check_qr_setup.php` in your browser - it will tell you exactly what's wrong.

### Solution A: Re-download from GitHub
Make sure you download the **entire repository**, including the `vendor` folder. The vendor folder is about 18MB and is required.

### Solution B: Install using Composer (if vendor folder is missing)
If the vendor folder wasn't included in your download, you can install it:

```bash
# Install Composer (if not installed)
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install dependencies
cd /path/to/your/project
composer install
```

## Requirements

- PHP 8.2 or higher
- PHP GD extension enabled
- `vendor` directory present (included in GitHub repo)

## Troubleshooting

### Error: "QR Code library not found"
- **Cause:** The `vendor` directory is missing
- **Solution:** Make sure you downloaded/uploaded the entire repository including the `vendor` folder

### Error: "500 Internal Server Error"
- Check PHP error logs
- Visit `check_qr_setup.php` to see what's wrong
- Verify PHP version is 8.2+
- Verify GD extension is enabled

### QR codes work on DirectAdmin but not on localhost
- Make sure you uploaded the `vendor` folder to your localhost
- The `vendor` folder must be in the same directory as `qr_code.php`

## For Repository Maintainers

To ensure drag-and-drop works for all users:
1. **Keep the `vendor` directory committed to GitHub** (it's not in `.gitignore`)
2. The `vendor` folder is about 18MB - this is acceptable for drag-and-drop installation
3. Users should download the entire repository, not just specific files

