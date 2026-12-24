<?php
// Name: Dennis Groos
// Student ID: 10963604
// Question 1: Test program for StudentRecord
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Turns true or false into a word that is easy to read
function result(bool $added): string
{
    return $added ? 'added' : 'rejected';
}

$student = new StudentRecord('10234567', 'Ama Mensah');
echo "Student: {$student->getName()} ({$student->studentId})\n";
echo "Average with no scores: {$student->getAverage()}\n";

echo "\n--- Valid scores ---\n";
echo 'DCIT 201, 85: ' . result($student->addScore('DCIT 201', 85)) . "\n";
echo 'DCIT 203, 72.5: ' . result($student->addScore('DCIT 203', 72.5)) . "\n";
echo 'MATH 223, 40: ' . result($student->addScore('MATH 223', 40)) . "\n";

echo "\n--- Invalid scores ---\n";
echo 'DCIT 205, 120 (above 100): ' . result($student->addScore('DCIT 205', 120)) . "\n";
echo 'DCIT 205, -5 (below 0): ' . result($student->addScore('DCIT 205', -5)) . "\n";
echo 'DCIT 201, 90 (duplicate): ' . result($student->addScore('DCIT 201', 90)) . "\n";
echo 'dcit201, 60 (bad format): ' . result($student->addScore('dcit201', 60)) . "\n";

echo "\n--- Results ---\n";
echo "Courses: {$student->getCourseCount()}\n";
echo "DCIT 203 score: {$student->getScore('DCIT 203')}\n";
echo "Average: {$student->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'DCIT 299'] as $course) {
    echo "Grade for $course: {$student->getGrade($course)}\n";
}

echo "\n--- Name change ---\n";
$student->setName('  Ama Owusu  ');
echo "Trimmed name: [{$student->getName()}]\n";

echo "\n--- Errors caught ---\n";
try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}
try {
    new StudentRecord('123', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}
try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Reading \$scores: {$e->getMessage()}\n";
}
try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Changing \$studentId: {$e->getMessage()}\n";
}
