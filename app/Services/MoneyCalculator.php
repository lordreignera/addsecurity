<?php

namespace App\Services;

class MoneyCalculator
{
    public static function multiply(float|int|string $unitAmount, int $quantity): float
    {
        return self::minorUnits($unitAmount) * $quantity / 100;
    }

    public static function subtract(float|int|string $revenue, float|int|string $cost): float
    {
        return (self::minorUnits($revenue) - self::minorUnits($cost)) / 100;
    }

    public static function marginPercentage(float|int|string $revenue, float|int|string $cost): float
    {
        $amount = self::minorUnits($revenue);

        return $amount > 0 ? round(($amount - self::minorUnits($cost)) / $amount * 100, 1) : 0.0;
    }

    private static function minorUnits(float|int|string $amount): int
    {
        return (int) round((float) $amount * 100, 0, PHP_ROUND_HALF_UP);
    }
}
