# Rahul Canteen

Responsive PHP/MySQL school canteen ordering site for SMKN 1 Cibinong. Visible UI copy is Indonesian; source names and comments are English.

## Run with XAMPP

1. Copy this folder to `C:\xampp\htdocs\rahul-canteen` (or point Apache at this folder).
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `database.sql`. The import creates `rahul_canteen`, categories, all 32 menu products, orders, order items, payments, and the admin user.
4. If your MySQL credentials differ, update `config/database.php`.
5. Open `http://localhost/rahul-canteen/`.

Development admin login: `admin@rahulcanteen.local` / `admin123`.

## Implemented flow

- Menu is seeded from the supplied reference: 19 snacks, 8 heavy meals, and 5 drinks with the exact requested names/prices.
- Search, category tabs, availability/sold-out state, localStorage cart, quantity controls, persistent MySQL orders, checkout, QRIS/Cash demo payment, order tracking, QR token generation, staff token verification, status workflow, admin authentication, menu creation, optional product uploads, and sold-out toggles.
- QR codes contain only the order token. The demo payment page is clearly labeled and changes an order to PAID only after the user confirms the simulated payment.

## Notes for production

- Replace the demo payment handler with a real payment provider webhook and verify provider signatures server-side.
- Add camera scanning via a maintained QR scanner library or the BarcodeDetector API after choosing the supported device/browser matrix.
- Move DB credentials to environment variables, enforce HTTPS, add rate limiting, rotate the demo admin password, and add stricter upload resizing/virus scanning.
