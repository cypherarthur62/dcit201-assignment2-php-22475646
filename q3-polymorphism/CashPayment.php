<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 3: Polymorphism - Cash Payment

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
