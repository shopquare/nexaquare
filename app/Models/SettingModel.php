<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class SettingModel extends Model
{
    protected string $table = 'settings';
    public function upsert(string $key, string $value): void
    {
        $stmt = $this->db()->prepare('UPDATE settings SET setting_value = ? WHERE setting_key = ?');
        $stmt->execute([$value, $key]);
    }
}
