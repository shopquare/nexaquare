# Deployment (Shared Hosting / Hostinger)

1. Upload all project files to `public_html/` (or subdomain root).
2. Create a MySQL database and user in hPanel/cPanel.
3. Create `.env` on the server with `APP_ENV="production"`, `APP_DEBUG="false"`, `APP_URL="https://nexaquare.com"`, and your production DB credentials.
4. Import `database/migrations/001_initial_schema.sql` via phpMyAdmin or run `php database/migrate.php --seed` over SSH.
5. Ensure `storage/logs/`, `storage/cache/`, and `public/uploads/` are writable (`755`).
6. Immediately change the default `admin@nexaquare.com` password after first login.

## Automated CI/CD (GitHub Actions)
The workflow in `.github/workflows/ci-cd.yml` runs on every push/PR to `main`:
1. **CI:** Lints all PHP files, spins up MySQL 8.0, runs `php database/migrate.php --seed`, and executes `php tests/smoke.php`.
2. **CD (FTPS Deploy):** Automatically deploys on push to `main` when these GitHub Repository Secrets are configured under **Settings -> Secrets and variables -> Actions**:
   - `FTP_SERVER` (e.g. `ftp.yourdomain.com`)
   - `FTP_USERNAME`
   - `FTP_PASSWORD`
   - `FTP_SERVER_DIR` (optional, defaults to `/public_html/`)
