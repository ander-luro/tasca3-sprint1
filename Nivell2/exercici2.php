<?php
$grades = [
    "Marc"=>[9,7,8,9,6],
    "Alba"=>[6,4,8,6,7],
    "Dani" =>[5,7,6,8,7],
    "Ariadna" => [7,8,6,8,9]
    ];

    function calculateStudentAverage (array $grades) : void{
        foreach ($grades as $name => $grade){
            $studentAverage = array_sum($grade)/count($grade);
            echo "$name average is: $studentAverage\n";
        }
    }

    calculateStudentAverage($grades);

