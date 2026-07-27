<?php

namespace App\Enums;

enum UserRole: string
{
    case Analyst = 'analyst';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Analyst => 'Analyst',
            self::Admin => 'Admin',
        };
    }

    public static function internalValues(): array
    {
        return [
            self::Analyst->value,
            self::Admin->value,
        ];
    }
}
