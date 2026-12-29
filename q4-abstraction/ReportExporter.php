<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 4: Abstraction - Report Exporter

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title
    ) {
    }

    abstract protected function formatHeader(array $headers): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $recordCount): string
    {
        return "\nTotal Records: {$recordCount}\n" . $this->stamp();
    }

    final public function export(array $data): string
    {
        if (empty($data)) {
            return $this->title . "\n\nNo records available.\n"
                . $this->formatFooter(0);
        }

        $headers = array_keys($data[0]);

        $output = $this->formatHeader($headers);

        foreach ($data as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($data));

        return $output;
    }

    public function saveReport(
        array $data,
        string $filename,
        string $directory = 'output'
    ): string {
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $filename = pathinfo($filename, PATHINFO_FILENAME)
            . '.' . $this->getExtension();

        $path = rtrim($directory, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . $filename;

        $result = file_put_contents($path, $this->export($data));

        if ($result === false) {
            throw new RuntimeException("Failed to save report.");
        }

        return $path;
    }

    }
