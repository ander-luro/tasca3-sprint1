<?php
$colors = ["Groc", "Verd", "Blau", "Rosa", "Blanc", "Negre"];

echo "Array inicial:\n";
print_r($colors);

echo "\nNúmero d'elements inicial: " . count($colors) . "\n";

unset($colors[3]); //eliminem l'element "Rosa"

echo "Array després d'eliminar un element:\n";
print_r($colors);

echo "\nArray amb els índexs normalitzats:\n";
$colors = array_values($colors); // normalitzem els índexs
print_r($colors);

echo "\nNúmero d'elements final: " . count($colors);
?>