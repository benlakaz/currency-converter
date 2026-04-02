<?php

namespace App\Model;

use App\Exception\CurrencyException;

class ConversionRecord
{
    private float $initialAmount;
    private string $fromCurrency;
    private float $convertedAmount;
    private string $toCurrency;

    public function __construct(
        float $initialAmount,
        string $fromCurrency,
        float $convertedAmount,
        string $toCurrency
    ) {
        if ($initialAmount <= 0) {
            throw new CurrencyException('Amount must be greater than zero.');
        }

        $this->initialAmount   = $initialAmount;
        $this->fromCurrency    = strtoupper($fromCurrency);
        $this->convertedAmount = $convertedAmount;
        $this->toCurrency      = strtoupper($toCurrency);
    }

    public function getInitialAmount(): float
    {
        return $this->initialAmount;
    }

    public function getFromCurrency(): string
    {
        return $this->fromCurrency;
    }

    public function getConvertedAmount(): float
    {
        return $this->convertedAmount;
    }

    public function getToCurrency(): string
    {
        return $this->toCurrency;
    }

    // formats the record as a CSV row
    public function toCsvRow(): string
    {
        return sprintf(
            '%s %s,%s %s',
            number_format($this->initialAmount, 2),
            $this->fromCurrency,
            number_format($this->convertedAmount, 2),
            $this->toCurrency
        );
    }
}
