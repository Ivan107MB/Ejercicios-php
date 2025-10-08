<?php
echo "<h2>Palíndromos</h2>";
// Función para verificar si un texto es palíndromo
function esPalindromo($texto) {
    $texto = strtolower(str_replace(" ", "", $texto)); // minúsculas y sin espacios
    $invertido = strrev($texto); // texto invertido
    return $texto == $invertido;
}

// Probar con ejemplos
$ejemplos = ["Anita lava la tina", "PHP"];

foreach ($ejemplos as $palabra) {
    if (esPalindromo($palabra)) {
        echo "'$palabra' es un palíndromo.<br>";
    } else {
        echo "'$palabra' NO es un palíndromo.<br>";
    }
}
?>
