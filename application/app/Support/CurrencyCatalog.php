<?php

namespace App\Support;

final class CurrencyCatalog
{
    public const SYMBOLS = [
        'USD' => '$',
        'SAR' => 'SAR',
        'EGP' => 'EGP',
        'EUR' => '€',
        'AED' => 'AED',
    ];

    public static function codes(): array
    {
        return array_keys(self::SYMBOLS);
    }

    public static function supports(string $currency): bool
    {
        return array_key_exists(strtoupper(trim($currency)), self::SYMBOLS);
    }
}
