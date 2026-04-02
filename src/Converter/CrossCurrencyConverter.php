<?php

namespace App\Converter;

use App\Config\ExchangeRates;

// handles conversion between two non-AUD currencies
// e.g. 100 USD to GBP: first USD -> AUD, then AUD -> GBP
class CrossCurrencyConverter
{
    public function convert(float $amount, string $from, string $to): float
    {
        // step 1: foreign to AUD
        $audAmount = $amount * ExchangeRates::getRate($from);

        // step 2: AUD to target foreign
        return $audAmount / ExchangeRates::getRate($to);
    }
}
