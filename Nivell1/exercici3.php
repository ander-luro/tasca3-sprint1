<?php
declare(strict_types=1);

$words = ["House", "MOUSE", "phone", "Robot"];
$letter = "O";

function allWordsContainLetter (array $words, string $letter) : bool{
    if(empty($words) || empty($letter)) throw new InvalidArgumentException("Invalid arguments.");

    $letter = strtolower($letter);
    foreach ($words as $word) {
        $word = strtolower($word);
        if (!str_contains($word, $letter)) {
            return false;
        }
    }
    return true;
}

try{
    if (allWordsContainLetter($words, $letter)) {
        echo "The following words contain the letter '$letter': " . implode(', ', $words) . PHP_EOL;
    } else {
        echo "Not all of the following words contain the letter '$letter': " . implode(', ', $words) . PHP_EOL;
    }
} catch(InvalidArgumentException $e) {
    echo $e->getMessage();
}
