<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 2: Inheritance - Food Item

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(): bool
    {
        return new DateTime($this->expiryDate) < new DateTime('today');
    }

    protected function getAdditionalSummary(): string
    {
        return " | Expiry Date: {$this->expiryDate}"
            . " | Expired: " . ($this->isExpired() ? "Yes" : "No");
    }
}
