<?php

$score = 72;

if ($score >= 90) {
    echo "Grade: A\n";
} elseif ($score >= 80) {
    echo "Grade: B\n";
} elseif ($score >= 70) {
    echo "Grade: C\n";
} else {
    echo "Grade: D\n";
}

// Boolean logic
$age = 20;
$hasID = false;

if ($age >= 18 && $hasID === true) {
    echo "Access granted\n";
} else {
    echo "Access denied\n";
}

$number = "10";

if ($number == 10) {
    echo "Loose match\n";
}

if ($number === 10) {
    echo "Strict match\n";
}
