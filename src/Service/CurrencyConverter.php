<?php

namespace App\Service;

use App\Config\ExchangeRates;
use App\Exception\CurrencyException;
use App\Model\ConversionRecord;
use App\Repository\ConversionRepository;
use App\Converter\AudToForeignConverter;
use App\Converter\CrossCurrencyConverter;
use App\Converter\ForeignToAudConverter;

class CurrencyConverter
{
    private ConversionRepository $repository;

    public function __construct(ConversionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function convert(float $amount, string $from, string $to): ConversionRecord
    {
        $from = strtoupper($from);
        $to   = strtoupper($to);

        if (!ExchangeRates::isSupported($from)) {
            throw new CurrencyException("Unsupported currency: {$from}");
        }

        if (!ExchangeRates::isSupported($to)) {
            throw new CurrencyException("Unsupported currency: {$to}");
        }

        if ($from === $to) {
            throw new CurrencyException('From and to currencies cannot be the same.');
        }

        $converter       = $this->getConverter($from, $to);
        $convertedAmount = $converter->convert($amount, $from, $to);

        $record = new ConversionRecord($amount, $from, $convertedAmount, $to);
        $this->repository->save($record);

        return $record;
    }

    // returns the right converter based on the currencies
    private function getConverter(string $from, string $to)
    {
        if ($from === 'AUD') {
            return new AudToForeignConverter();
        }

        if ($to === 'AUD') {
            return new ForeignToAudConverter();
        }

        return new CrossCurrencyConverter();
    }
}
