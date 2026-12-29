<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 4: Abstraction - Timestampable Trait

trait Timestampable
{
    protected function stamp(): string
    {
        return "Generated on " . date('Y-m-d H:i:s');
    }
}
