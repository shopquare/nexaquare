<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class UserModel extends Model
{
    protected string $table = 'users';
    public function allWithRoles(): array
    {
        return $this->db()->query(
            'SELECT u.id, u.name, u.email, u.status, u.last_login_at, u.created_at, r.name AS role_name, r.slug AS role_slug
             FROM users u INNER JOIN roles r ON r.id = u.role_id ORDER BY u.id DESC'
        )->fetchAll();
    }
}
