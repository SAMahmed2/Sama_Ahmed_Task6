<?php

$students = [
    ["Ahmed", 95],
    ["Mohamed", 82],
    ["Ali", 74],
    ["Sara", 61],
    ["Mona", 48]
];

$passed = 0;
$failed = 0;
$total = 0;

$topStudent = "";
$topMark = 0;

foreach ($students as $student) {

    $name = $student[0];
    $mark = $student[1];

    // تحديد التقدير
    if ($mark >= 90) {
        $grade = "A";
    } elseif ($mark >= 80) {
        $grade = "B";
    } elseif ($mark >= 70) {
        $grade = "C";
    } elseif ($mark >= 60) {
        $grade = "D";
    } else {
        $grade = "F";
    }

    // طباعة الاسم والدرجة والتقدير
    echo "Student: $name <br>";
    echo "Mark: $mark <br>";
    echo "Grade: $grade <br><br>";

    // عدد الناجحين والراسبين
    if ($mark >= 60) {
        $passed++;
    } else {
        $failed++;
    }

    // مجموع الدرجات
    $total += $mark;

    // أعلى درجة
    if ($mark > $topMark) {
        $topMark = $mark;
        $topStudent = $name;
    }
}

// متوسط الدرجات
$average = $total / count($students);

// النتائج النهائية
echo "Passed Students: $passed <br>";
echo "Failed Students: $failed <br>";
echo "Average Marks: $average <br>";
echo "Top Student: $topStudent ($topMark)";

?>