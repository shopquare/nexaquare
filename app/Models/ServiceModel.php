<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class ServiceModel extends Model
{
    protected string $table = 'services';
    public function featured(): array
    {
        return $this->findAll('is_active = 1 AND is_featured = 1', [], 'sort_order ASC, id ASC');
    }
    public function active(): array
    {
        return $this->findAll('is_active = 1', [], 'sort_order ASC, id ASC');
    }
}
