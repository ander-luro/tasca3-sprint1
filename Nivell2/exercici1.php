<?php
$guests1 = ["Maria", "Diego", "Alba", "Monica", "Irene"];
$guests2 = ["Irene", "Marcelo", "Diego", "Julen", "Txell"];

$commonGuests = array_intersect($guests1, $guests2);
echo "List of common guests:" . PHP_EOL;
print_r($commonGuests);

echo "List of guests without repetitions:" . PHP_EOL;
$allGuests = array_merge($guests1, $guests2);
$allGuests = array_unique($allGuests);
print_r($allGuests);

echo "List of exclusive guests from array 1:" . PHP_EOL;
$uniqueGuests1 = array_diff($guests1, $guests2);
print_r($uniqueGuests1);

echo "List of exclusive guests from array 2:" . PHP_EOL;
$uniqueGuests2 = array_diff($guests2, $guests1);
print_r($uniqueGuests2);

