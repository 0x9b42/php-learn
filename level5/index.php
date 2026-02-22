<?php

declare(strict_types=1);

function greet($name)
{
  return "Hello, $name\n";
}

echo greet("Sora");

function add(int $a, int $b): int
{
  return $a + $b;
}

$result = add(5, 7);
echo "Sum: $result\n";
add("5", 7);

// Default parameter
function power($number, $exp = 2)
{
  return $number ** $exp;
}

echo "Power: " . power(3) . "\n";

function calculateAge($birthYear)
{
  return 2026 - $birthYear;
}

echo "" . calculateAge(2000) . "\n";

function isEven($number)
{
  return $number % 2 == 0;
}

var_dump(isEven(10));
var_dump(isEven(7));

function countAdmins($users)
{
  $total = 0;
  foreach ($users as $user) {
    if ($user["role"] == "admin") {
      $total++;
    }
    return $total;
  }
}

$users = [
  ["name" => "Alice", "role" => "admin"],
  ["name" => "Bob", "role" => "editor"],
  ["name" => "Charlie", "role" => "user"]
];

echo "count admin: " . countAdmins($users) . "\n";
