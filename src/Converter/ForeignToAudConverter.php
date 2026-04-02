<?php

namespace App\Converter;

use App\Config\ExchangeRates;

// converts a foreign currency to AUD
// e.g. 100 USD to AUD: 100 * 1.5 = 150 AUD
class ForeignToAudConverter
{
    public function convert(float $amount, string $from, string $to): float
    {
        $rate = ExchangeRates::getRate($from);
        return $amount * $rate;
    }
}
