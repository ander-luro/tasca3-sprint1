<?php
$grades = [
    "Marc"=>[9,7,8,9,6],
    "Alba"=>[6,4,8,6,7],
    "Dani" =>[5,7,6,8,7],
    "Ariadna" => [7,8,6,8,9]
    ];

    function calculateStudentAverage (array $studentGrades) : float{
        return array_sum($studentGrades)/count($studentGrades);
    }
    
    foreach ($grades as $name => $studentGrades){
        $studentAverage = calculateStudentAverage($studentGrades);
        echo "$name average is $studentAverage\n";
    }

    function calculateClassAverage (array $grades) : float{
        $sumTotalGrades = 0;
        foreach ($grades as $studentGrades){
            $studentAverage = calculateStudentAverage($studentGrades);
            $sumTotalGrades += $studentAverage;
        }
        return $sumTotalGrades/count($grades);
    }

    $classAverage = calculateClassAverage($grades);
    echo "Class average is $classAverage";