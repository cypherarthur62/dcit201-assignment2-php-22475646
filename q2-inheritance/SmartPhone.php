<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 2: Inheritance - Smartphone

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );
    }

    public function getStorageGB(): int
    {
        return $this->storageGB;
    }

    protected function getAdditionalSummary(): string
    {
        return parent::getAdditionalSummary()
            . " | Storage: {$this->storageGB}GB";
    }
}
