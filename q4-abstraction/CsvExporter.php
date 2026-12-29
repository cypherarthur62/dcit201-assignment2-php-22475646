<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 4: Abstraction - CSV Exporter

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $headers): string
    {
        return implode(',', $headers) . "\n";
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            array_values($row)
        );

        return implode(',', $values) . "\n";
    }

    public function getExtension(): string
    {
        return "csv";
    }
}
