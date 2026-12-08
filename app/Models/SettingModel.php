<?php
declare(strict_types=1);
namespace App\Models;
use Core\Model;

final class SettingModel extends Model
{
    protected string $table = 'settings';
    public function upsert(string $key, string $value, string $group = 'general', string $type = 'text'): void
    {
        $stmt = $this->db()->prepare(
            'INSERT INTO settings (setting_key, setting_value, setting_group, setting_type)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $stmt->execute([$key, $value, $group, $type]);
    }
}
