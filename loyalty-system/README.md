# Factory Customer Loyalty Rewards System

A Core PHP and MySQL starter application for customer registration, product QR generation, one-time QR redemption, points tracking and reward redemption.

## Requirements
- Windows with XAMPP (Apache, PHP 8+, MySQL/MariaDB)
- phpMyAdmin
- Modern browser; mobile camera access requires HTTPS or localhost
- Internet connection for Bootstrap and QR scanner CDN scripts

## Installation
1. Copy the `loyalty-system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin and import `database.sql`.
4. Edit `config/config.php` and set DB credentials and `BASE_URL`.
5. Visit `http://localhost/loyalty-system/`.

For phone access on the same Wi-Fi, find your PC IPv4 address using `ipconfig` and set BASE_URL to `http://YOUR-PC-IP/loyalty-system`. Allow Apache through Windows Firewall on a trusted private network. Open that address on the phone. HTTP over a LAN IP generally will not grant camera access because browser camera APIs require a secure context.

## Mobile HTTPS camera testing
Use a trusted HTTPS development tunnel (for example, a reputable tunnel provider) or configure a local HTTPS certificate whose issuing CA is installed and trusted by the phone. Set BASE_URL to the resulting HTTPS address before generating QR labels. Do not use `localhost` in QR URLs that are scanned by a phone. Keep the tunnel private and do not expose a real production database or admin panel without further hardening.

## Admin setup
Generate a password hash locally with PHP:
`php -r "echo password_hash('Choose-A-Strong-Password', PASSWORD_DEFAULT), PHP_EOL;"`
Then insert the hash into the admins table:
`INSERT INTO admins(name,email,password_hash) VALUES('Factory Admin','admin@example.com','PASTE_HASH_HERE');`
Log in at `/auth/admin_login.php`. Change the sample password immediately and do not use the example credentials in production.

## QR labels
1. Log in as admin.
2. Add/activate a product and set its reward points.
3. Open QR Codes, select product and quantity, then generate.
4. Print the generated labels. The QR URL contains an unpredictable token; only its SHA-256 hash is stored in MySQL.
5. Set the correct BASE_URL before generating labels. If the URL changes later, previously printed QR codes will still point to the old address.

## Notes and limitations
- This is a functional learning-project baseline, not a production-certified deployment.
- The QR image is rendered in the browser using QRCode.js CDN. The QR token is stored as a hash. Bulk ZIP/PDF export, image upload, detailed charts, password reset, email verification, coupon-use workflow and advanced audit tooling are not included in this initial build.
- Scan attempts are recorded for recognised previously redeemed codes. Unknown tokens are not logged because no QR record can be linked.
- Verify actual mobile camera behavior on your target Android/iPhone and HTTPS setup.
- Do not claim a test passed until you have run it in your environment.
