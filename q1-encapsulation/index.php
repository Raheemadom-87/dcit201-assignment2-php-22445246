<?php

declare(strict_types=1);

// STUDENT NAME: RAHEEM NORTEI ADOM
// STUDENT ID: 22445246
// QUESTION NUMBER: 1

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD DEMO\n\n";

// We first create a valid StudentRecord
$student = new StudentRecord('22467893', '  Ibrahim  ');
echo "Student ID: {$student->studentId}\n";
echo "Student Name: {$student->getName()}\n\n";

// We then add valid scores
echo "Adding Valid Scores\n";
echo "Add DCIT 201 (84.5): " . ($student->addScore('DCIT 201', 84.5) ? 'Success' : 'Rejected') . "\n";
echo "Add DCIT 203 (76.0): " . ($student->addScore('DCIT 203', 76.0) ? 'Success' : 'Rejected') . "\n";
echo "Add MATH 223 (62.0): " . ($student->addScore('MATH 223', 62.0) ? 'Success' : 'Rejected') . "\n\n";

// We then test invalid score additions
echo "Testing Score Validation\n";
echo "Score > 100 (DCIT 205, 105): " . ($student->addScore('DCIT 205', 105.0) ? 'Success' : 'Rejected') . "\n";
echo "Duplicate course (DCIT 201, 90): " . ($student->addScore('DCIT 201', 90.0) ? 'Success' : 'Rejected') . "\n";
echo "Bad format lowercase (dcit 205, 80): " . ($student->addScore('dcit 205', 80.0) ? 'Success' : 'Rejected') . "\n";
echo "Bad format no space (DCIT205, 80): " . ($student->addScore('DCIT205', 80.0) ? 'Success' : 'Rejected') . "\n\n";

// We then display course count, average, and grades
echo "Academic Summary\n";
echo "Courses Taken: {$student->getCourseCount()}\n";
echo "Average Score: {$student->getAverage()}\n";
echo "Grade for DCIT 201: {$student->getGrade('DCIT 201')}\n";
echo "Grade for DCIT 203: {$student->getGrade('DCIT 203')}\n";
echo "Grade for MATH 223: {$student->getGrade('MATH 223')}\n";
echo "Grade for Unregistered Course (STAT 201): {$student->getGrade('STAT 201')}\n\n";

// Try/Catch Encapsulation & Immutability Demonstrations
echo "Encapsulation & Immutability Checks\n";

// Check A: Reject empty name
try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught InvalidArgumentException (Empty Name): {$e->getMessage()}\n";
}

// Check B: Direct access to private $scores throws an Error in PHP 8+
try {
    $scores = $student->scores;
} catch (Error $e) {
    echo "Caught Error (Accessing Private \$scores): {$e->getMessage()}\n";
}

// Check C: Modifying readonly $studentId throws an Error in PHP 8.1+
try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Caught Error (Modifying Readonly \$studentId): {$e->getMessage()}\n";
}
