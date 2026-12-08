<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class PageModel extends Model
{
    protected string $table = 'pages';
    public function bySlug(string $slug): ?array
    {
        $stmt = $this->db()->prepare('SELECT * FROM pages WHERE slug = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
