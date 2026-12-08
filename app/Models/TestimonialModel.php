<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class TestimonialModel extends Model
{
    protected string $table = 'testimonials';
    public function active(): array
    {
        return $this->findAll('is_active = 1', [], 'sort_order ASC, id ASC');
    }
}
