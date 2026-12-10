<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class ProductModel extends Model
{
    protected string $table = 'products';

    public function active(): array
    {
        return $this->findAll('is_active = 1', [], 'id ASC');
    }

    public function bySlug(string $slug): ?array
    {
        $stmt = $this->db()->prepare('SELECT * FROM products WHERE slug = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
