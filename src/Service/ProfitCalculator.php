<?php

namespace App\Service;

use App\Config\ExchangeRates;
use App\Repository\ConversionRepository;
use App\Converter\ForeignToAudConverter;

class ProfitCalculator
{
    // company takes 15% from every conversion
    const PROFIT_RATE = 0.15;

    private ConversionRepository $repository;

    public function __construct(ConversionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getTotalProfit(): float
    {
        $records     = $this->repository->findAll();
        $totalProfit = 0.0;

        foreach ($records as $record) {
            $audAmount    = $this->getAudAmount($record);
            $totalProfit += $audAmount * self::PROFIT_RATE;
        }

        return $totalProfit;
    }

    // profit is always in AUD so we need to get the AUD value of each conversion
    private function getAudAmount($record): float
    {
        // if converting to AUD, the converted amount is already in AUD
        if ($record->getToCurrency() === 'AUD') {
            return $record->getConvertedAmount();
        }

        // if converting from AUD, the initial amount is in AUD
        if ($record->getFromCurrency() === 'AUD') {
            return $record->getInitialAmount();
        }

        // cross currency - convert the result back to AUD to get the AUD value
        $converter = new ForeignToAudConverter();
        return $converter->convert($record->getConvertedAmount(), $record->getToCurrency(), 'AUD');
    }
}
