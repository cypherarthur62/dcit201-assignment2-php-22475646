<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 3: Polymorphism - Checkout

function checkout(PaymentMethod $method, float $amount): array
{
    if ($amount <= 0) {
        throw new InvalidArgumentException(
            "Payment amount must be greater than zero."
        );
    }

    $fee = $method->getFee($amount);

    return [
        "payment_method" => $method->getName(),
        "amount" => $amount,
        "fee" => round($fee, 2),
        "total" => round($amount + $fee, 2)
    ];
}
