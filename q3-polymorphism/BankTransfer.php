<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 3: Polymorphism - Bank Transfer

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException(
                "Bank name cannot be empty."
            );
        }
    }

    public function getName(): string
    {
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
