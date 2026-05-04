<?php

namespace App\Enums;

enum UserRole: string
{
    case Mahasiswa = 'mahasiswa';
    case Alumni = 'alumni';
    case Admin = 'admin';

    public static function values(): array
    {
        return array_map(static fn (self $role) => $role->value, self::cases());
    }

    public static function options(): array
    {
        return [
            self::Mahasiswa->value => 'Mahasiswa',
            self::Alumni->value => 'Alumni',
            self::Admin->value => 'Admin',
        ];
    }
}
