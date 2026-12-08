<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class TimelineModel extends Model
{
    protected string $table = 'timeline_items';
    public function active(): array
    {
        return $this->findAll('is_active = 1', [], 'sort_order ASC, id ASC');
    }
}
