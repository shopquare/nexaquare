<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class CustomerModel extends Model
{
    protected string $table = 'customers';
    public function active(): array
    {
        return $this->findAll('is_active = 1', [], 'sort_order ASC, id ASC');
    }
}
