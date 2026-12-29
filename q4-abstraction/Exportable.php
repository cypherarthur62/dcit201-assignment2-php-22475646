<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 4: Abstraction - Exportable Interface

interface Exportable
{
    public function export(array $data): string;

    public function getExtension(): string;
}
