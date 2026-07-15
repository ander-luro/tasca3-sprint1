<?php
$colors = ["Yellow", "Green", "Blue", "Pink", "White", "Black"];

echo "1. Initial array:" . PHP_EOL;
print_r($colors); 

echo PHP_EOL . "2. Initial number of elements: " . count($colors) . PHP_EOL;

unset($colors[3]); //removes "Pink"

echo "3. Array after removing an element:" . PHP_EOL;
print_r($colors);

echo PHP_EOL . "4. Reindexed array:" . PHP_EOL;
$colors = array_values($colors); // reindex the array
print_r($colors);

echo PHP_EOL . "5. Final number of elements: " . count($colors);


