<?php

namespace App\Services;

class CreditApplicationCalculator
{
    public const MONTHLY_RATE = 0.02;

    public function monthlyPayment(int|float $principal, int $months): int
    {
        if ($principal <= 0 || $months <= 0) {
            return 0;
        }

        $factor = (1 + self::MONTHLY_RATE) ** $months;
        $payment = $principal * ((self::MONTHLY_RATE * $factor) / ($factor - 1));

        return (int) round($payment);
    }
}
