<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 3: Polymorphism - Payment Interface

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
