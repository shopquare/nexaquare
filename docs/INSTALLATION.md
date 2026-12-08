# Installation (Local XAMPP)

1. Place the project in `c:\xampp\htdocs\nexaquare`.
2. Ensure Apache and MySQL are running in XAMPP.
3. Copy `.env.example` to `.env` and verify DB credentials (`DB_NAME=nexaquare_db`, `DB_USER=root`, `DB_PASS=`).
4. Run migrations and seed data:
   ```powershell
   C:\xampp\php\php.exe database\migrate.php --seed
   ```
5. Visit `http://localhost/nexaquare/`.
6. **Default Seeded Accounts:**
   - Admin: `admin@nexaquare.com` / `Admin@123` (`/admin/login`)
   - Customer: `customer@nexaquare.com` / `Customer@123` (`/customer-cabinet`)
