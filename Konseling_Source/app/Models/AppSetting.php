<?php

namespace App\Models;

class AppSetting extends Model
{
    public function value(string $key, string $default = ''): string
    {
        $stmt = $this->db->prepare('SELECT setting_value FROM app_settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        return (string) ($stmt->fetchColumn() ?: $default);
    }
}

