<?php

namespace App\Repository;

use App\Model\ConversionRecord;

class ConversionRepository
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    public function save(ConversionRecord $record): void
    {
        file_put_contents($this->filePath, $record->toCsvRow() . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    public function findAll(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $records = [];
        $lines   = file($this->filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $parts = explode(',', $line);

            if (count($parts) !== 2) {
                continue;
            }

            [$initialPart, $convertedPart] = $parts;
            [$initialAmount, $fromCurrency] = explode(' ', trim($initialPart));
            [$convertedAmount, $toCurrency] = explode(' ', trim($convertedPart));

            $records[] = new ConversionRecord(
                (float) $initialAmount,
                $fromCurrency,
                (float) $convertedAmount,
                $toCurrency
            );
        }

        return $records;
    }
}
