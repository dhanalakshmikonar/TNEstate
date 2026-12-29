# Deploy Tilak Nagar Realty on Render

This project includes a Dockerfile for the Laravel application. The image builds Vite assets and runs Apache with the public directory as its document root. Startup runs pending migrations against the configured MySQL database.

## 1. Prepare the repository

Push the contents of `tilak-nagar/` to a GitHub repository. The repository root should contain `Dockerfile`, `artisan`, and `composer.json`. Do not upload `.env`, credentials, `vendor/`, or `node_modules/`. The included ignore files exclude these from normal Git and Docker workflows.

## 2. Create a database

Use the [Render MySQL template](https://render.com/templates/mysql) with persistent storage, or provision a managed MySQL service elsewhere. For a Render private MySQL service, use its private hostname and place the web service in the same region. Create a database and a dedicated application user with access to that database.

### Free database option for testing

[TiDB Cloud Starter](https://docs.pingcap.com/tidbcloud/tidb-cloud-quickstart/) offers a free MySQL-compatible quota. TiDB differs from MySQL, so verify migrations and application features on the new database before relying on it.

Create a Starter instance and use its SQL Editor to run `CREATE DATABASE IF NOT EXISTS tilak_nagar_estates;`. Open **Connect** and copy the public host, port and complete username. In Render, set `DB_CONNECTION=mysql`, `DB_HOST` to that host, `DB_PORT` to that port, `DB_DATABASE=tilak_nagar_estates`, `DB_USERNAME` and `DB_PASSWORD` to the actual credentials, and `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`. Leave `DB_URL` unset if using these individual settings. Configure the TiDB firewall to allow the Render service's outbound IP ranges.

Push the updated Dockerfile and configuration, then redeploy. Uploaded files on a free Render service remain temporary. Keep a copy of photos or configure durable object storage before production use.

## 3. Create the web service

In Render, select **New → Web Service**, connect the repository, and choose **Docker**. If the repository contains the outer project folder, set the root directory to `tilak-nagar`. Set the health check path to `/up`.

For uploaded property photos to survive restarts, attach a persistent disk to a paid web service at `/var/www/html/storage/app/public`. The current application stores uploads on the local public disk. A free web service cannot attach a persistent disk. For a free web service, implement object storage and update the upload and image URL handling before accepting uploads.

## 4. Set environment variables

Set these in the Render dashboard using your actual service URL and database credentials.

```dotenv
APP_NAME="Tilak Nagar Realty"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://YOUR-SERVICE.onrender.com
ASSET_URL=https://YOUR-SERVICE.onrender.com
APP_KEY=base64:YOUR_GENERATED_KEY
DB_CONNECTION=mysql
DB_HOST=YOUR_MYSQL_HOST
DB_PORT=3306
DB_DATABASE=YOUR_DATABASE
DB_USERNAME=YOUR_APP_USER
DB_PASSWORD=YOUR_PASSWORD
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=public
LOG_CHANNEL=stderr
```

Generate an application key locally with `php artisan key:generate --show` and paste the output into the Render environment settings. Keep the key stable and private. Do not set `DB_HOST` to your computer's localhost address.

## 5. Deploy and create an administrator

Deploy the web service and open its HTTPS URL. The startup script runs migrations. Register your account on the deployed site. On a paid service, open **Shell** and run

```sh
php artisan estates:grant-admin konardhanalakshmi@gmail.com
```

Confirm the prompt, then sign in and open `/admin`. Free web services do not include Shell access. If using a free service, arrange a secure one-time administrative command through your deployment process or use a paid service for the initial setup. Never commit a password or a public admin-creation endpoint.

## Existing local data

The Render database starts empty. To move existing listings and accounts, export and restore your local MySQL database using a secure connection and transfer the corresponding uploaded files to the persistent disk. Back up first and verify the migration history before deploying. Do not seed sample data in production.

The supplied configuration uses synchronous queues for initial deployment. For larger workloads, switch to a database queue and run a separate worker. Configure a scheduler if you need the application's scheduled analytics cleanup.
