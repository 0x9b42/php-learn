<?php

$numbers = [10, 20, 30, 40];

echo "first number: " . $numbers[0] . "\n";
/* echo "first number: " . $numbers[10] . "\n"; */

$numbers[] = 50;

echo "all numbers:\n";

foreach ($numbers as $num) {
  echo "$num\n";
}

echo "---\n";
// associative array
$user = [
  "name" => "Sora",
  "age" => 21,
  "role" => "admin"
];

echo "user name: " . $user["name"] . "\n";
echo "user role: " . $user["role"] . "\n";


$total = 0;
foreach ($numbers as $num) {
  $total += $num;
}
echo "total: " . $total . "\n";


if ($user["role"] === "admin") {
  echo "Full access\n";
} else {
  echo "Limited access\n";
}

$users = [
  ["name" => "Alice", "role" => "admin"],
  ["name" => "Bob", "role" => "editor"],
  ["name" => "Charlie", "role" => "user"]
];

foreach ($users as $user) {
  echo $user["name"] . " is " . $user["role"] . "\n";
}

$total_admin = 0;
foreach ($users as $user) {
  if ($user["role"] == "admin") {
    $total_admin++;
  }
}

echo "admin count: " . $total_admin . "\n";
