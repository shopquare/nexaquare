<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class TeamMemberModel extends Model
{
    protected string $table = 'team_members';
    public function leadership(): array
    {
        return $this->findAll('is_active = 1 AND is_leadership = 1', [], 'sort_order ASC, id ASC');
    }
    public function active(): array
    {
        return $this->findAll('is_active = 1', [], 'sort_order ASC, id ASC');
    }
}
