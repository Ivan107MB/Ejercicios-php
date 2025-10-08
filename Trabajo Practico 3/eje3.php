<?php
// Cadena de texto
$frase = "Programar en PHP es divertido";

// 1) Longitud de la cadena
$longitud = strlen($frase);

// 2) Cuántas veces aparece la letra "e"
$cantidadE = substr_count($frase, "e");

// 3) La cadena invertida
$invertida = strrev($frase);

// 4) La frase en mayúsculas
$mayusculas = strtoupper($frase);

// Mostramos resultados
echo "<h2>Manipulación de Cadenas</h2>";
echo "Frase original: $frase <br>";
echo "Longitud de la cadena: $longitud caracteres <br>";
echo "Cantidad de veces que aparece la letra 'e': $cantidadE <br>";
echo "Cadena invertida: $invertida <br>";
echo "Frase en mayúsculas: $mayusculas <br>";
?>
