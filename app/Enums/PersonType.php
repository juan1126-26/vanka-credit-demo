<?php

namespace App\Enums;

enum PersonType: string
{
    case Natural = 'natural';
    case Legal = 'legal';

    public function label(): string
    {
        return match ($this) {
            self::Natural => 'Persona natural',
            self::Legal => 'Persona juridica',
        };
    }
}
