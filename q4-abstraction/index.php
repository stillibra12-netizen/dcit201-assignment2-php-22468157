<?php
declare(strict_types=1);

// Name: IBRAHIM LAWAL | Student ID: 22468157 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }
    $filePath = $outputDir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filePath, $e->export($rows) . "\n");
    return 'output/' . $basename . '.' . $e->getFileExtension();
}

$scores = [
    ["Student ID" => "22468157", "Name" => "Ibrahim Lawal", "Course" => "DCIT 201", "Score" => 88],
    ["Student ID" => "22468190", "Name" => "Ama Mensah", "Course" => "DCIT 201", "Score" => 92],
    ["Student ID" => "22468214", "Name" => "Kwame Boateng", "Course" => "DCIT 201", "Score" => 76]
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-27");
$mdExporter = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-27");

echo "--- CSV Export ---\n";
echo $csvExporter->export($scores) . "\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($scores) . "\n\n";

$csvPath = saveReport($csvExporter, $scores, "lab_scores");
$mdPath = saveReport($mdExporter, $scores, "lab_scores");

echo "Saved CSV to: " . $csvPath . "\n";
echo "Saved Markdown to: " . $mdPath . "\n\n";

try {
    $report = new ReportExporter("Test", "2026-12-27");
} catch (Error $e) {
    echo "Caught abstract instantiation error: " . $e->getMessage() . "\n";
}
