# Deploying to InfinityFree

1. Create a MySQL database in your InfinityFree control panel. Note DB host is not localhost but something like `sqlXXX.epizy.com`.
2. Upload the contents of the project to `htdocs/`.
3. Ensure `public/` files are web-root; if InfinityFree forces `htdocs` as root, move files from `public/` into `htdocs/` and adjust `.htaccess` accordingly.
4. Set environment variables via PHP code in `app/Config/env.php` (edit the defaults) because InfinityFree may not allow `.env`.
5. Import the SQL schema from `database/schema.sql` into the MySQL database.
6. Update payment keys in `app/Config/env.php`.
7. Test routes: `/`, `/cars`, `/booking`, `/payment/checkout`.

Note: Payment gateways are stubbed for redirect; replace with real SDK/server calls for production.
