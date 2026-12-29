# Tilak Nagar Estates

A Laravel property marketplace for residential and commercial listings in Tilak Nagar. Browse buying and rental collections, compare properties, send enquiries, request visits and manage listings through the admin area.

## Local setup

Install PHP and Composer compatible with `composer.json`, Node.js, and MySQL or MariaDB. Start MySQL in XAMPP and create a database named `tilak_nagar_estates` using phpMyAdmin or the MySQL client.

From this directory, run the following in PowerShell.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Only copy `.env.example` and generate a key on a fresh installation. Keep the existing `.env` and application key on an established installation. Set the database host, port, database name and credentials in `.env` to match your MySQL instance. The example uses port 3307.

```powershell
php artisan migrate
php artisan storage:link
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Open [the local site](http://127.0.0.1:8000). If the storage link already exists, leave it in place.

## Listings and administration

Register an account, then grant it admin access from the application directory.

```powershell
php artisan estates:grant-admin your-email@example.com
```

Use the admin area to create and edit listings, upload photos and review enquiries and visit requests. For an empty local database, optional demonstration listings can be added with the following command.

```powershell
php artisan db:seed --class=DemoPropertySeeder
```

Sample listings and reference photos are illustrative. Replace them with verified property information and authorized photos before publishing. The sample seeder skips databases that already contain properties.

## Background tasks and deployment

Run `php artisan queue:work` for queued jobs and `php artisan schedule:work` locally for scheduled tasks. In production, configure a scheduler and queue worker, set `APP_ENV=production` and `APP_DEBUG=false`, use secure database credentials and HTTPS, and point the web server document root at `public/`. Configure mail and storage for the deployment environment.
