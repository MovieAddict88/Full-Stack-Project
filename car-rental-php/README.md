# Car Rental Management System (PHP + MySQL)

- Public website to browse cars and book rentals
- Booking with 20% deposit and remaining balance
- PHP native MVC-style routing, InfinityFree-friendly (no Composer required)
- Payment options: Manual/Bank/GCash/PayMaya (with proof upload), stubs for PayPal, Stripe, PayMongo
- Colorful responsive admin panel with monitoring
- Currency: Philippine Peso (₱)

## Quick Start (Local)
1. Create MySQL DB and import `database/schema.sql`.
2. Edit `app/Config/env.php` with DB credentials.
3. Run with PHP built-in server:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Visit `http://localhost:8000`.

## Deploy to InfinityFree
- Upload project to `htdocs/`. If `public/` cannot be root, move files from `public/` into `htdocs/` and adjust paths.
- Use MySQL host provided by InfinityFree (e.g., `sqlXXX.epizy.com`).
- Import `database/schema.sql` via phpMyAdmin.
- Set payment keys inside `app/Config/env.php` (no `.env`).

## Payment Notes
- Live integrations require provider SDKs/APIs. Replace `PaypalGateway`, `StripeGateway`, and `PaymongoGateway` with real implementations and handle webhooks to mark `deposit` or `balance` as paid.
- Manual/bank/gcash/paymaya record pending payment with optional proof upload and can be approved in admin.

## Directory Structure
- `public/` front controller and assets
- `app/` MVC (Controllers, Models, Views, Payments)
- `database/` schema and seeds
- `storage/payment_proofs/` for uploads

## Security
- Validate file uploads and limit size/type in production
- Use prepared statements (already) and escape outputs (already)
- Add CSRF tokens before production
