<?php
$paraules = ["taula", "lluna", "Aigua", "rosa"];



function revisarLletres (array $paraules, string $lletra) : bool{
    $lletra = strtolower($lletra);
    foreach ($paraules as $paraula) {
        $paraula = strtolower($paraula);
        if (!str_contains($paraula, $lletra)) {
            return false;
        }
    }
    return true;
}


echo revisarLletres($paraules, "A") ? "True" : "False";