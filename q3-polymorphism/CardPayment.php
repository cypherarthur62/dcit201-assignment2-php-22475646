<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 3: Polymorphism - Card Payment

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
        if (!preg_match('/^\d{16}$/', $cardNumber)) {
            throw new InvalidArgumentException(
                "Card number must contain exactly 16 digits."
            );
        }
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
