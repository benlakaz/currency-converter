<?php

namespace App\Config;

use App\Exception\CurrencyException;

class ExchangeRates
{
 
    // Example: 1 USD = 1.5 AUD, so 'USD' => 1.5
     
    private static array $rates = [
        'USD' => 1.5,
        'NZD' => 0.9,
        'GBP' => 1.7,
        'EUR' => 1.5,
    ];

    public static function getRate(string $currency): float
    {
        $currency = strtoupper($currency);

        if (!isset(self::$rates[$currency])) {
            throw new CurrencyException("Unsupported currency: {$currency}");
        }

        return self::$rates[$currency];
    }

    public static function isSupported(string $currency): bool
    {
        $currency = strtoupper($currency);
        return $currency === 'AUD' || isset(self::$rates[$currency]);
    }

    public static function getSupportedCurrencies(): array
    {
        return array_merge(['AUD'], array_keys(self::$rates));
    }
}
