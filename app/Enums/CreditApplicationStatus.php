<?php

namespace App\Enums;

enum CreditApplicationStatus: string
{
    case Draft = 'draft';
    case Received = 'received';
    case Analyzed = 'analyzed';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Borrador',
            self::Received => 'Recibida',
            self::Analyzed => 'Analizado',
            self::Approved => 'Aprobado',
            self::Rejected => 'Rechazado',
        };
    }
}
