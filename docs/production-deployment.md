# Production deployment

## Before deployment

- Provision PHP 8.2 or newer with the Laravel requirements and PDO MySQL.
- Point the web server document root at the repository public directory.
- Configure HTTPS and set APP_URL and MPESA_CALLBACK_URL to the real HTTPS domain.
- Copy .env.example to .env on the server and set a unique APP_KEY, database credentials, SMTP credentials, and live M-Pesa credentials. Keep .env outside source control.
- Back up the production database before applying migrations.

## Build and release

Install production PHP dependencies with composer install --no-dev --prefer-dist --optimize-autoloader, build assets with npm ci followed by npm run build, then run php artisan migrate --force, php artisan storage:link, and php artisan optimize.

Set APP_DEBUG=false and APP_ENV=production. The deploy user must be able to write to storage/ and bootstrap/cache/; these directories must not be writable by the public web server beyond what the application requires.

Run queue workers under a process supervisor because the application uses the database queue. Configure a scheduler cron to run php artisan schedule:run every minute if scheduled tasks are added.

## Administrator bootstrap

The default db:seed command no longer creates demo users or orders. To create the first administrator, set ADMIN_EMAIL and a unique ADMIN_PASSWORD of at least 16 characters in the server environment, then run php artisan db:seed --class=AdminSeeder --force.

Remove the bootstrap password from the server environment after the administrator is created. The seeder does not reset an existing account's password.

## Payment readiness

Use Safaricom production credentials and the production API base URL. Confirm the callback URL is publicly reachable over HTTPS before accepting payments. M-Pesa callbacks are public server-to-server requests and currently have no provider signature verification; reconcile successful receipts against the Daraja portal before fulfillment while that verification gap remains.
