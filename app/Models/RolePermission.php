<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class RolePermission extends Model
{
    protected $fillable = ['module_key', 'module_label', 'super_admin', 'admin_gudang', 'panitia'];

    private static ?array $cachedMatrix = null;

    protected function casts(): array
    {
        return [
            'super_admin' => 'boolean',
            'admin_gudang' => 'boolean',
            'panitia' => 'boolean',
        ];
    }

    public static function clearCache(): void
    {
        self::$cachedMatrix = null;
    }

    public static function canAccess(string $role, string $moduleKey): bool
    {
        $col = match ($role) {
            'super_admin' => 'super_admin',
            'pegawai', 'panitia' => 'panitia',
            default => 'admin_gudang',
        };

        if ($col === 'super_admin' && $moduleKey === 'admin') {
            return true;
        }

        if (self::$cachedMatrix === null) {
            try {
                if (!Schema::hasTable('role_permissions')) {
                    return $col !== 'panitia' || in_array($moduleKey, ['requests', 'training_materials'], true);
                }
                self::$cachedMatrix = self::all()->keyBy('module_key')->all();
            } catch (\Throwable) {
                return $col !== 'panitia' || in_array($moduleKey, ['requests', 'training_materials'], true);
            }
        }

        $row = self::$cachedMatrix[$moduleKey] ?? null;
        if (!$row) {
            return $col === 'super_admin';
        }

        return (bool) $row->{$col};
    }
}
