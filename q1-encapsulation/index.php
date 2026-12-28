<?php
declare(strict_types=1);

// Name: Appiah Kwame Oheneba Agyabinti
// Student ID: 22449802
// Question 1

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord("22449802", "  Ama Mensah  ");

echo "STUDENT DETAILS\n";
echo "ID: " . $student->studentId . "\n";
echo "Name: " . $student->getName() . "\n";
printf("Initial average: %.2f\n", $student->getAverage());

echo "\nSCORE TESTS\n";

function showResult(string $label, bool $result): void
{
    echo $label . ": " . ($result ? "true" : "false") . "\n";
}

showResult("DCIT 201", $student->addScore("DCIT 201", 85));
showResult("DCIT 203", $student->addScore("DCIT 203", 76));
showResult("MATH 223", $student->addScore("MATH 223", 63));
showResult("Above 100", $student->addScore("DCIT 205", 105));
showResult("Below zero", $student->addScore("DCIT 207", -5));
showResult("Duplicate course", $student->addScore("DCIT 201", 40));
showResult("Invalid course code", $student->addScore("DCIT211", 80));

echo "\nRESULTS\n";
echo "Course count: " . $student->getCourseCount() . "\n";
echo "DCIT 201 score: " . $student->getScore("DCIT 201") . "\n";
printf("Average: %.2f\n", $student->getAverage());

foreach (["DCIT 201", "DCIT 203", "MATH 223", "DCIT 211"] as $courseCode) {
    echo $courseCode . " grade: " . $student->getGrade($courseCode) . "\n";
}

echo "\nVALIDATION TESTS\n";

try {
    new StudentRecord("1234ABCD", "Kojo");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    print_r($student->scores);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}