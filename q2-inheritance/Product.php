<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        return "Product: {$this->name} | Price: GHS "
            . number_format($this->price, 2)
            . " | SKU: {$this->sku}"
            . $this->getAdditionalSummary();
    }

    protected function getAdditionalSummary(): string
    {
        return "";
    }

    public function applyDiscount(float $percentage): void
    {
        if ($percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= $this->price * ($percentage / 100);
    }
}
