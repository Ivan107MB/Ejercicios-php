<?php
// Creamos un array vacío
$numeros = [];

// Generamos 10 números aleatorios entre 1 y 100
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

// Mostramos todos los números generados
echo "<h2>Números generados:</h2>";
echo implode(", ", $numeros);

// Mostramos solo los números pares
echo "<h2>Números pares:</h2>";
foreach ($numeros as $num) {
    if ($num % 2 == 0) {
        echo $num . " ";
    }
}

// Calculamos el mayor y menor valor
$mayor = max($numeros);
$menor = min($numeros);

echo "<h2>Mayor valor:</h2> $mayor";
echo "<h2>Menor valor:</h2> $menor";
?>
