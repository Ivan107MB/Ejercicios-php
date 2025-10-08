<?php
echo "<h2>Contador de Palabras</h2>";

// Frase ingresada (ejemplo fijo)
$frase = "Programar en PHP es divertido";

// Cantidad de palabras
$cantPalabras = str_word_count($frase);

// Cantidad de letras (quitamos espacios)
$cantLetras = strlen(str_replace(" ", "", $frase));

// Palabra más larga
$palabras = explode(" ", $frase);
$palabraLarga = "";
foreach ($palabras as $p) {
    if (strlen($p) > strlen($palabraLarga)) {
        $palabraLarga = $p;
    }
}

// Mostramos resultados
echo "Frase: $frase <br>";
echo "Cantidad de palabras: $cantPalabras <br>";
echo "Cantidad de letras: $cantLetras <br>";
echo "La palabra más larga es: $palabraLarga <br>";
?>
