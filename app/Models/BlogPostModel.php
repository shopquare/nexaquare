<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class BlogPostModel extends Model
{
    protected string $table = 'blog_posts';
    public function published(?string $category = null): array
    {
        if ($category && $category !== 'all') {
            return $this->findAll('status = ? AND category = ?', ['published', $category], 'published_at DESC, id DESC');
        }
        return $this->findAll('status = ?', ['published'], 'published_at DESC, id DESC');
    }
    public function categories(): array
    {
        return $this->db()->query("SELECT DISTINCT category FROM blog_posts WHERE status = 'published' ORDER BY category ASC")->fetchAll(\PDO::FETCH_COLUMN);
    }
    public function bySlug(string $slug): ?array
    {
        $stmt = $this->db()->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 'published' LIMIT 1");
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
