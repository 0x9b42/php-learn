<?php

// FOR LOOP
for ($i = 2; $i <= 20; $i += 2) {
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

for ($i = 1; $i < 7; $i++) {
  for ($j = 1; $j < $i; $j++) {
    echo '*';
  }
  echo "\n";
}
