<?php

declare(strict_types=1);

function usage()
{
  echo "example: ?name=YourName&birthyear=2020<br>";
  echo "example: ?mode=number&value=1337<br>";
  exit;
}

function handleUserMode()
{
  if (!isset($_GET["name"]) || !isset($_GET["birthyear"])) {
    echo "example: ?name=YourName&birthyear=2020<br>";
    exit;
  }
  $birthyear = $_GET["birthyear"];

  if (!is_numeric($birthyear)) {
    echo "'$birthyear' is not numeric!";
    exit;
  }

  $name = $_GET["name"];
  $age = 2026 - $birthyear;

  $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
  echo "hello, $safeName<br>";
  echo "age: " . $age . "<br>";
  echo "request method: " . $_SERVER["REQUEST_METHOD"] . "<br>";
  exit;
}

function handleNumberMode()
{
  if (!isset($_GET["value"])) {
    usage();
  }

  $num = $_GET["value"];
  if (!is_numeric($num)) {
    echo "value '$num' is not numeric<br>";
    exit;
  }

  if ($num % 2 === 0) {
    echo "$num is even<br>";
  } else echo "$num is odd<br>";

  exit;
}

$mode = $_GET["mode"] ?? null;
if ($mode === "number") {
  handleNumberMode();
} else if (isset($_GET["name"]))
  handleUserMode();
else usage();
