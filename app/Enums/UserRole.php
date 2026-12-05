<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case User = 'user';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::User => 'Pengguna',
        };
    }

    /** Peran yang boleh mengelola akun pengguna. */
    public static function managers(): array
    {
        return [self::SuperAdmin, self::Admin];
    }

    /** Semua nilai peran sebagai string. */
    public static function values(): array
    {
        return array_map(fn (self $role) => $role->value, self::cases());
    }
}
