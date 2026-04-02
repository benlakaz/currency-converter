<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repository\ConversionRepository;
use App\Service\ProfitCalculator;

$csvPath = __DIR__ . '/../storage/conversions.csv';

// conversions.csv should exist first in storage before running this
if (!file_exists($csvPath)) {
    echo "No conversions found. Run convert.php first." . PHP_EOL;
    exit(1);
}

$repository = new ConversionRepository($csvPath);
$calculator = new ProfitCalculator($repository);

$total = $calculator->getTotalProfit();

echo sprintf("Total profit: %.2f AUD", $total) . PHP_EOL;
