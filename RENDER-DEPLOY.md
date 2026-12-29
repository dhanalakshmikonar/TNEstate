# Render Free deployment with Docker and SQLite

This setup runs the existing Laravel application with Apache, built Vite assets and a local SQLite database. It requires no external database.

## Important data limitation

Render Free has an ephemeral filesystem. The SQLite database, uploaded photos, accounts, property edits, enquiries and consent records can all disappear on a restart, spin-down or redeploy. The startup script creates a new database when the file is missing. This setup is suitable for demonstrations and testing, and should not be the sole store for real customer data. Keep independent backups of anything important. No existing local MySQL data is automatically copied.

## Deploy

1. Push the contents of `tilak-nagar/` to a Git repository. The repository root should contain `Dockerfile`, `artisan` and `composer.json`. If the repository contains the outer folder, set Render's root directory to `tilak-nagar`. Never commit `.env`, database files or credentials.
2. In Render choose **New → Web Service**, connect the repository, select **Docker** and the **Free** instance type. Set the health check path to `/health`.
3. Generate a key locally from the application directory with `php artisan key:generate --show`. Set the following variables in Render's **Environment** page, replacing the example URL and key with your values.

   ```dotenv
   APP_NAME=Tilak Nagar Realty
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://YOUR-SERVICE.onrender.com
   APP_KEY=base64:YOUR_GENERATED_KEY
   DB_CONNECTION=sqlite
   DB_DATABASE=/var/www/html/storage/app/database.sqlite
   SESSION_DRIVER=database
   SESSION_SECURE_COOKIE=true
   CACHE_STORE=database
   QUEUE_CONNECTION=sync
   FILESYSTEM_DISK=public
   LOG_CHANNEL=stderr
   ```

   Paste the complete generated key, including its existing `base64:` prefix. Remove old `DB_URL`, `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` and MySQL SSL settings. Keep the key private and stable.
4. For admin access without Render Shell, set `BOOTSTRAP_ADMIN_EMAIL`, `BOOTSTRAP_ADMIN_PASSWORD` (a strong password of at least 12 characters) and optionally `BOOTSTRAP_ADMIN_NAME` in Render's private environment settings. Startup creates the admin if absent. An existing non-admin account is promoted only if the supplied password matches. An existing admin's password is never changed. These secrets must remain configured if you want the admin recreated after the ephemeral database is lost.
5. Save and deploy. Startup creates the SQLite file, runs `php artisan migrate --force`, creates the public storage link and starts Apache on Render's `PORT`. Open the HTTPS URL, then sign in and visit `/admin`.

## Checks and limitations

- `/health` returns only `OK` when the database is reachable and `Unavailable` with HTTP 503 otherwise. It has no session or authentication requirement and exposes no diagnostics.
- Uploaded images work through `/storage` while the current filesystem exists. They can disappear alongside the database. Durable object storage would require additional configuration and is outside this free-only setup.
- Render Free can spin down when idle. Allow time for the first request after waking.
- Existing local accounts and listings remain in the local database. Migrating that data to SQLite requires a separate export/import process and is not performed by startup.
