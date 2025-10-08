
<?php
// Función recursiva para calcular el factorial
function factorial($n) {
    if ($n == 0 || $n == 1) {
        return 1; // Caso base
    } else {
        return $n * factorial($n - 1); // Llamada recursiva
    }
}

// Probamos la función
echo "<h2>Factoriales</h2>";
echo "Factorial de 5 = " . factorial(5) . "<br>";
echo "Factorial de 7 = " . factorial(7) . "<br>";
?>
