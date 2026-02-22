<?php

// FOR LOOP
for ($i = 1; $i <= 5; $i++) {
  echo "For loop iteration: $i\n";
}

echo "----\n";

// WHILE LOOP
$count = 1;

while ($count <= 3) {
  echo "While loop count: $count\n";
  $count++;
}

echo "----\n";

// FOREACH LOOP
$fruits = ["apple", "banana", "mango"];

foreach ($fruits as $fruit) {
  echo "Fruit: $fruit\n";
}

echo "\n----\n";
echo "count down\n";
for ($i = 5; $i > 0; $i--) {
  echo "$i\n";
}
echo "Blast off";
echo "\n---- Even Numbers ----\n";

for ($i = 1; $i <= 20; $i++) {
  if ($i % 2 === 0) {
    echo "$i\n";
  }
}
echo "---- Odd or Even ----\n";

$number = 7;

if ($number % 2 === 0) {
  echo "$number is even\n";
} else {
  echo "$number is odd\n";
}
echo "---- Pattern ----\n";

for ($i = 1; $i <= 5; $i++) {
  for ($j = 1; $j <= $i; $j++) {
    echo "*";
  }
  echo "\n";
}
