<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 4: Abstraction Testing

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

echo "REPORT EXPORT SYSTEM\n";
echo "====================\n\n";

// Sample report data
$data = [
    [
        "Student ID" => "22475646",
        "Name" => "Samuel Arthur",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "22475647",
        "Name" => "John Mensah",
        "Course" => "DCIT 203",
        "Score" => 78
    ],
    [
        "Student ID" => "22475648",
        "Name" => "Ama Mensah",
        "Course" => "DCIT 205",
        "Score" => 92
    ]
];

// Create exporters
$csvExporter = new CsvExporter("Student Academic Report");
$markdownExporter = new MarkdownExporter("Student Academic Report");

// Export CSV
echo "CSV REPORT\n";
echo "==========\n";
echo $csvExporter->export($data) . "\n";

// Export Markdown
echo "MARKDOWN REPORT\n";
echo "===============\n";
echo $markdownExporter->export($data) . "\n";

// Save both reports
echo "SAVING REPORTS\n";
echo "==============\n";

$csvPath = $csvExporter->saveReport(
    $data,
    "student-report",
    "q4-abstraction/output"
);

$markdownPath = $markdownExporter->saveReport(
    $data,
    "student-report",
    "q4-abstraction/output"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

// Test abstract class instantiation
echo "\nABSTRACT CLASS TEST\n";

try {
    new ReportExporter("Test Report");
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
