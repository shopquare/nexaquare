# Database

- **Engine:** MySQL / MariaDB (`InnoDB`, `utf8mb4_unicode_ci`) via `Core\Database` (PDO singleton with `ATTR_EMULATE_PREPARES => false`).
- **Migrations:** `database/migrations/001_initial_schema.sql` tracked in `migrations`.
- **Seeding:** `database/seeds/seed.php` (idempotent transaction-wrapped seeding).
- **Runner:** `php database/migrate.php --seed`

## Core Tables
- **Auth & RBAC:** `roles`, `permissions`, `role_permissions`, `users` (FK `role_id -> roles.id`), `activity_logs`
- **CMS & Navigation:** `settings`, `modules`, `navigation_items` (self-referencing `parent_id`), `pages`
- **Catalog & Content:** `services`, `products`, `pricing_plans` (FK `product_id -> products.id`), `timeline_items`, `team_members`, `testimonials`, `faqs`, `blog_posts` (FK `author_id -> users.id`), `customers`
- **Leads & Forms:** `quotes`, `contact_messages`, `newsletter_subscribers`
