<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repository\ConversionRepository;
use App\Service\CurrencyConverter;
use App\Exception\CurrencyException;

if ($argc !== 4) {
    echo "Usage: php convert.php <amount> <from> <to>" . PHP_EOL;
    echo "Example: php convert.php 100 USD AUD" . PHP_EOL;
    exit(1);
}

$amount = (float) $argv[1];
$from   = $argv[2];
$to     = $argv[3];

if ($amount <= 0) {
    echo "Error: amount must be greater than zero." . PHP_EOL;
    exit(1);
}

$csvPath    = __DIR__ . '/../storage/conversions.csv';
$repository = new ConversionRepository($csvPath);
$converter  = new CurrencyConverter($repository);

try {
    $record = $converter->convert($amount, $from, $to);
    echo sprintf(
        '%.2f %s = %.2f %s',
        $record->getInitialAmount(),
        $record->getFromCurrency(),
        $record->getConvertedAmount(),
        $record->getToCurrency()
    ) . PHP_EOL;
} catch (CurrencyException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
    exit(1);
}
