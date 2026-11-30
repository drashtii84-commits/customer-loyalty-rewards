# Architecture
## Stack
HTML/CSS/Bootstrap for UI, JavaScript and Html5-QRCode for camera scanning, Core PHP for server logic, PDO for database access, MySQL/InnoDB for persistence.

## Request flow
Browser -> PHP page/API -> PDO prepared query -> MySQL. The browser scanner extracts a QR URL/token and posts the token to `verify.php`. PHP hashes the token, locks the QR row, validates product/customer status, updates points and records the scan in one transaction.

## Main tables
- admins/customers: authentication and account state
- products: product details and reward points
- qr_codes: one hashed random token per physical box
- scan_transactions: successful and rejected attempts
- rewards/reward_redemptions: reward catalogue and issued coupons
- points_transactions: immutable-style points ledger

## Workflows
Customer: register -> login -> scan -> server verification -> points ledger and balance -> redeem reward.
Admin: login -> manage products/rewards -> generate unique QR tokens -> print labels -> inspect customers and reports.

## Diagram
Customer/Admin browser -> HTML/CSS/JavaScript -> Core PHP -> PDO -> MySQL. Camera scanner sends decoded token to PHP; PHP never trusts a points value from the browser.
