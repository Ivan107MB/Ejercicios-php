<?php
echo "<h2>Ordenamiento Manual</h2>";

// Crear array de 10 números aleatorios
$numeros = [];
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

echo "Array original: " . implode(", ", $numeros) . "<br>";

// Ordenamiento manual (método burbuja)
for ($i = 0; $i < count($numeros) - 1; $i++) {
    for ($j = 0; $j < count($numeros) - $i - 1; $j++) {
        if ($numeros[$j] > $numeros[$j + 1]) {
            $temp = $numeros[$j];
            $numeros[$j] = $numeros[$j + 1];
            $numeros[$j + 1] = $temp;
        }
    }
}

echo "Array ordenado: " . implode(", ", $numeros) . "<br>";
?>
