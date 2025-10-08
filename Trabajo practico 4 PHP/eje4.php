<?php
echo "<h2>Matriz 4x4</h2>";
// Crear matriz 4x4 con números aleatorios
$matriz = [];
$suma = 0;

for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 4; $j++) {
        $matriz[$i][$j] = rand(1, 50);
        $suma += $matriz[$i][$j];
    }
}

// Mostrar como tabla HTML
echo "<table border='1' cellpadding='5'>";
for ($i = 0; $i < 4; $i++) {
    echo "<tr>";
    for ($j = 0; $j < 4; $j++) { 
        echo "<td>" . $matriz[$i][$j] . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "La suma de todos los elementos es: $suma <br>";
?>

