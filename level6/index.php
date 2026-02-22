<?php

declare(strict_types=1);

// CLI arguments
// $argv[0] = script name
// $argv[1] = first argument

function handleUserMode($name, $birthyear)
{
  if (!is_numeric($birthyear)) {
    echo "Invalid birth year\n";
    exit;
  }

  $age = 2026 - $birthyear;

  echo "Hello, $name\n";
  echo "Age: $age\n";
}

function handleNumberMode($number)
{
  if (is_numeric($number)) {
    if ($number % 2 === 0) {
      echo "$number is even\n";
    } else {
      echo "$number is odd\n";
    }
    exit;
  } else {
    echo "number entered '$number' is not numeric\n";
  }
}

if (!isset($argv[1])) {
    echo "Usage:\n";
    echo "php index.php YourName birthyear\n";
    echo "php index.php number value\n";
    exit;
}

if ($argv[1] === "number") {

    if (!isset($argv[2])) {
        echo "Usage: php index.php number value\n";
        exit;
    }

    handleNumberMode($argv[2]);

} else {

    if (!isset($argv[2])) {
        echo "Usage: php index.php YourName birthyear\n";
        exit;
    }

    handleUserMode($argv[1], $argv[2]);
}
