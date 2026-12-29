<?php
declare(strict_types=1);

// Name: Samuel Nana Kojo Arthur
// Student ID: 22475646
// Question 1: Encapsulation Testing

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n";
echo "=======================\n\n";

$student = new StudentRecord("22475646", "Samuel Arthur");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Adding valid scores
echo "ADDING VALID SCORES\n";
var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 203", 78.0));
var_dump($student->addScore("DCIT 205", 68.0));

// Testing rejected scores
echo "\nTESTING INVALID SCORES\n";
var_dump($student->addScore("DCIT 207", 105.0));
var_dump($student->addScore("DCIT 201", 90.0));
var_dump($student->addScore("DCIT201", 80.0));

// Average and course count
echo "\nACADEMIC SUMMARY\n";
echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

// Displaying grades
echo "\nCOURSE GRADES\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";
echo "DCIT 207: " . $student->getGrade("DCIT 207") . "\n";

// Testing empty name rejection
echo "\nTESTING EMPTY NAME\n";
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Testing private scores
echo "\nTESTING PRIVATE SCORES\n";
try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

// Testing readonly student ID
echo "\nTESTING READONLY STUDENT ID\n";
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Change rejected: " . $e->getMessage() . "\n";
}
