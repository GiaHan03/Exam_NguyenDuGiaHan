<?php
function countStudents($students): int
{
    return count($students);
}
function countMaleStudents($students): int
{
    $maleCount = 0;
    foreach ($students as $student) {
        if ($student->gender === "Nam") {
            $maleCount++;
        }
    }
    return $maleCount;
}
function countFemaleStudents($students): int
{
    $femaleCount = 0;
    foreach ($students as $student) {
        if ($student->gender === "Nữ") {
            $femaleCount++;
        }
    }
    return $femaleCount;
}
function countScholarshipStudents($students): int
{
    $scholarsCount = 0;
    foreach ($students as $student) {
        if ($student->getScholarship() === "Có") {
            $scholarsCount++;
        }
    }
    return $scholarsCount;
}
function countExcellentStudents($students): int
{
    $excellentCount = 0;
    foreach ($students as $student) {
        if ($student->getRank() === "Xuất sắc") {
            $excellentCount++;
        }
    }
    return $excellentCount;
}
function getAverageScore($students): float
{
    $sum=0;
    foreach ($students as $student) {
        $sum +=$student->getAverage();
    }
    return round($sum / count($students), 2);
}
function getHighestAverage($students): float
{
    $max = $students[0]->getAverage();

    foreach ($students as $student) {
        if ($student->getAverage() > $max) {
            $max = $student->getAverage();
        }
    }

    return $max;
}

function getLowestAverage($students): float
{
    $min = $students[0]->getAverage();

    foreach ($students as $student) {
        if ($student->getAverage() < $min) {
            $min = $student->getAverage();
        }
    }

    return $min;
}