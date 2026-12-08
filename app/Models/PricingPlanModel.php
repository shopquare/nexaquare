<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class PricingPlanModel extends Model
{
    protected string $table = 'pricing_plans';
    public function byType(string $type): array
    {
        return $this->findAll('module_type = ? AND is_active = 1', [$type], 'sort_order ASC, id ASC');
    }
}
