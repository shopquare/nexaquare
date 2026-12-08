# Development Guidelines

- **Adding a Model:** Extend `Core\Model` in `app/Models/` and set `protected string $table`.
- **Adding a Controller:** Extend `Core\Controller` in `app/Controllers/` or `modules/<Module>/Controllers/`.
- **Adding a Route:** Register in `routes/web.php` or `routes/api.php` with appropriate middleware (`['admin', 'permission:...', 'csrf']`).
- **Adding a View or Component:** Place reusable partials in `resources/components/` and views in `resources/views/`. Always escape output with `e()`.
- **Adding a Migration:** Add `002_description.sql` in `database/migrations/` and run `php database/migrate.php`.
