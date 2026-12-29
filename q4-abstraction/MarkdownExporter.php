<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 4: Abstraction - Markdown Exporter

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $headers): string
    {
        $output = "# {$this->title}\n\n";

        $output .= "| " . implode(' | ', $headers) . " |\n";
        $output .= "| " . implode(' | ', array_fill(0, count($headers), '---')) . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', array_values($row)) . " |\n";
    }

    public function getExtension(): string
    {
        return "md";
    }
}
