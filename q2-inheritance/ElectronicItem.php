<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 2: Inheritance - Electronic Item

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    protected function getAdditionalSummary(): string
    {
        return " | Warranty: {$this->warrantyMonths} months";
    }
}
