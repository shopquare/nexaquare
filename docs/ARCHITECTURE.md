# Architecture

NexaQuare is a modular, database-driven PHP 8+ MVC web application designed for shared hosting (XAMPP, Hostinger, Apache).

## Request Lifecycle
1. `.htaccess` blocks direct access to internal directories (`app/`, `config/`, `core/`, `database/`, `modules/`, `resources/`, `routes/`, `storage/`, `.env`) and serves `assets/` directly.
2. All web and API requests route through `index.php` -> `public/index.php`.
3. `public/index.php` loads `config/constants.php`, registers `Core\Autoloader` (PSR-4 mapping for `Core\`, `App\`, `Modules\`), loads `app/Helpers/functions.php`, sets the exception handler, starts `Core\Session`, and dispatches `Core\Router`.
4. `Core\Router` matches the HTTP method and path, executes route middleware (`auth`, `admin`, `permission:*`, `csrf`, `rate_limit:*`), and invokes the target controller.
5. `Core\Controller::view()` merges `App\Services\SiteService::sharedData()` (cached settings, navigation, active modules) and renders the view inside `resources/layouts/main.php` or `resources/layouts/admin.php`.
