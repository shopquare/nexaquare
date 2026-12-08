# Modules

- **Public Pages (`App\Controllers\PageController`)**: Serves `/`, `/products`, `/services`, `/why-us`, `/customers`, `/about-us`, `/careers`, `/blogs`, `/contact-us`, `/customer-cabinet` and backward-compatible `.html` aliases.
- **API (`App\Controllers\ApiController`)**: JSON endpoints under `/api/*` for quotes, contact messages, newsletter subscriptions, authentication, services, and blog posts.
- **Customer Cabinet (`App\Controllers\CabinetController`)**: Authenticated client dashboard (`/cabinet/dashboard`) and logout.
- **Admin Console (`Modules\Admin\Controllers\AdminController`)**: Protected by `admin` and `permission:*` middleware for managing services, blog posts, leads/quotes, system settings, module activation, and users/roles.
