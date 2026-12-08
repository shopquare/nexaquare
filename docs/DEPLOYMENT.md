# Deployment (Shared Hosting / Hostinger)

1. Upload all project files to `public_html/` (or subdomain root).
2. Create a MySQL database and user in hPanel/cPanel.
3. Create `.env` on the server with `APP_ENV="production"`, `APP_DEBUG="false"`, `APP_URL="https://nexaquare.com"`, and your production DB credentials.
4. Import `database/migrations/001_initial_schema.sql` via phpMyAdmin or run `php database/migrate.php --seed` over SSH.
5. Ensure `storage/logs/`, `storage/cache/`, and `public/uploads/` are writable (`755`).
6. Immediately change the default `admin@nexaquare.com` password after first login.
