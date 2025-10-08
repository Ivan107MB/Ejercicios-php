<?php
echo "<h2>Contador de Vocales y Consonantes</h2>";

// Frase de ejemplo
$frase = "Programar en PHP es divertido";

// Inicializamos contadores
$vocales = 0;
$consonantes = 0;

// Recorremos cada letra
$letras = str_split(strtolower($frase));
foreach ($letras as $l) {
    if (ctype_alpha($l)) { // solo letras
        if (in_array($l, ['a','e','i','o','u'])) {
            $vocales++;
        } else {
            $consonantes++;
        }
    }
}

$total = $vocales + $consonantes;
$porcentajeVocales = ($vocales / $total) * 100;
$porcentajeConsonantes = ($consonantes / $total) * 100;

// Mostrar resultados
echo "Frase: $frase <br>";
echo "Vocales: $vocales (" . round($porcentajeVocales, 2) . "%) <br>";
echo "Consonantes: $consonantes (" . round($porcentajeConsonantes, 2) . "%) <br>";
?>
