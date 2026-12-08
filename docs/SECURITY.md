# Security

- **CSRF:** Per-session 32-byte random token (`Core\Session::csrfToken()`), verified via `hash_equals` on all `POST` web/API forms (`csrf` middleware; returns HTTP `403` on mismatch).
- **XSS:** Output escaped via `e()` (`htmlspecialchars` with `ENT_QUOTES | ENT_SUBSTITUTE`, UTF-8).
- **SQL Injection:** All queries use PDO prepared statements (`ATTR_EMULATE_PREPARES => false`).
- **Authentication & Passwords:** `password_hash(..., PASSWORD_DEFAULT)` and `password_verify()`, `password_needs_rehash()`, and `session_regenerate_id(true)` on login.
- **RBAC:** Role-permission map in `config/permissions.php` enforced by `admin` and `permission:*` route middleware.
- **Rate Limiting:** File-backed per-IP/route sliding window (`App\Middleware\RateLimiter`).
- **HTTP Headers & File Protection:** `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, and `.htaccess` rules blocking `.env`, `config/`, `core/`, `storage/`, etc.
