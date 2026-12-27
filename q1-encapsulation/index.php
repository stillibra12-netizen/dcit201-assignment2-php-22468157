<?php
declare(strict_types=1);

// Name: IBRAHIM LAWAL | Student ID: 22468157 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22468157", "  Ibrahim Lawal  ");
echo "Student: " . $record->getName() . " (ID: " . $record->studentId . ")\n";
echo "Initial Average: " . $record->getAverage() . "\n\n";

echo "Adding DCIT 201 (85.5): " . ($record->addScore("DCIT 201", 85.5) ? "Added" : "Rejected") . "\n";
echo "Adding DCIT 203 (72.0): " . ($record->addScore("DCIT 203", 72.0) ? "Added" : "Rejected") . "\n";
echo "Adding MATH 223 (64.0): " . ($record->addScore("MATH 223", 64.0) ? "Added" : "Rejected") . "\n";
echo "Adding STAT 221 (41.0): " . ($record->addScore("STAT 221", 41.0) ? "Added" : "Rejected") . "\n";

echo "Adding score > 100 (DCIT 205, 105): " . ($record->addScore("DCIT 205", 105.0) ? "Added" : "Rejected") . "\n";
echo "Adding duplicate (DCIT 201, 90): " . ($record->addScore("DCIT 201", 90.0) ? "Added" : "Rejected") . "\n";
echo "Adding bad format (dcit201, 75): " . ($record->addScore("dcit201", 75.0) ? "Added" : "Rejected") . "\n\n";

echo "Course Count: " . $record->getCourseCount() . "\n";
echo "Average Score: " . number_format($record->getAverage(), 2) . "\n";
echo "Grade DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "Grade STAT 221: " . $record->getGrade("STAT 221") . "\n";
echo "Grade DCIT 299 (unregistered): " . $record->getGrade("DCIT 299") . "\n\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught empty name error: " . $e->getMessage() . "\n";
}

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Caught private \$scores access error: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Caught readonly \$studentId modification error: " . $e->getMessage() . "\n";
}
