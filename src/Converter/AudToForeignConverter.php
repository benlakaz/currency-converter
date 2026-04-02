<?php

namespace App\Converter;

use App\Config\ExchangeRates;

// converts AUD to a foreign currency
// e.g. 100 AUD to USD: 100 / 1.5 = 66.67 USD
class AudToForeignConverter
{
    public function convert(float $amount, string $from, string $to): float
    {
        $rate = ExchangeRates::getRate($to);
        return $amount / $rate;
    }
}
