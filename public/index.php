<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repository\ConversionRepository;
use App\Service\CurrencyConverter;
use App\Exception\CurrencyException;
use App\Config\ExchangeRates;

$result = null;
$error  = null;

$csvPath    = __DIR__ . '/../storage/conversions.csv';
$repository = new ConversionRepository($csvPath);
$converter  = new CurrencyConverter($repository);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float) ($_POST['amount'] ?? 0);
    $from   = trim($_POST['from'] ?? '');
    $to     = trim($_POST['to'] ?? '');

    try {
        $record = $converter->convert($amount, $from, $to);
        $result = sprintf(
            '%.2f %s = %.2f %s',
            $record->getInitialAmount(),
            $record->getFromCurrency(),
            $record->getConvertedAmount(),
            $record->getToCurrency()
        );
    } catch (CurrencyException $e) {
        $error = $e->getMessage();
    }
}

$currencies = ExchangeRates::getSupportedCurrencies();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Currency Converter</title>
</head>
<body>

<h2>Currency Converter</h2>

<form method="POST">
    <p>
        <label>Amount<br>
        <input type="number" name="amount" step="0.01" min="0.01"
               value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>" required>
        </label>
    </p>
    <p>
        <label>From<br>
        <select name="from">
            <?php foreach ($currencies as $code): ?>
                <option value="<?= $code ?>" <?= (($_POST['from'] ?? '') === $code) ? 'selected' : '' ?>>
                    <?= $code ?>
                </option>
            <?php endforeach; ?>
        </select>
        </label>
    </p>
    <p>
        <label>To<br>
        <select name="to">
            <?php foreach ($currencies as $code): ?>
                <option value="<?= $code ?>" <?= (($_POST['to'] ?? '') === $code) ? 'selected' : '' ?>>
                    <?= $code ?>
                </option>
            <?php endforeach; ?>
        </select>
        </label>
    </p>
    <p><button type="submit">Convert</button></p>
</form>

<?php if ($result): ?>
    <p><strong>Result:</strong> <?= htmlspecialchars($result) ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p style="color:red;">Error: <?= htmlspecialchars($error) ?></p>
<?php endif; ?>

</body>
</html>
