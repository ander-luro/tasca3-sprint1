<?php
declare(strict_types=1);

$grades = [
    "Marc"=>[9,7,8,9,6],
    "Alba"=>[6,4,8,6,7],
    "Dani" =>[5,7,6,8,7],
    "Ariadna" => [7,8,6,8,9]
    ];

function calculateStudentAverage (array $studentGrades) : float{
    if (empty ($studentGrades)) {
        throw new InvalidArgumentException("Student grades can't be empty.");
    }
    return array_sum($studentGrades)/count($studentGrades);
}

function calculateClassAverage (array $grades) : float{
    if (empty ($grades)){
        throw new InvalidArgumentException("The class has no students.");
    }

    $sumTotalGrades = 0;

    foreach ($grades as $studentGrades){
        $studentAverage = calculateStudentAverage($studentGrades);
        $sumTotalGrades += $studentAverage;
    }
    return $sumTotalGrades/count($grades);
}



try{
    foreach ($grades as $name => $studentGrades){
        echo "$name average is " . calculateStudentAverage($studentGrades). PHP_EOL;
    }
    echo "Class average is " . calculateClassAverage($grades);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage();
}