<?php
declare(strict_types=1);

// Name: IBRAHIM LAWAL | Student ID: 22468157 | Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        "Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4532-1100-8899-7741"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n\n", $totalFees);

try {
    $invalidMomo = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught invalid MoMo number: " . $e->getMessage() . "\n";
}
