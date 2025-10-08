<?php
echo "<h2>Conversor de Monedas</h2>";

// Funciones de conversión
function aDolares($pesos) {
    $tasa = 1000; // ejemplo: 1 USD = 1000 pesos
    return $pesos / $tasa;
}

function aEuros($pesos) {
    $tasa = 1100; // ejemplo: 1 EUR = 1100 pesos
    return $pesos / $tasa;
}

// Ejemplo de monto ingresado
$pesos = 5000;

// Conversiones
$dolares = aDolares($pesos);
$euros = aEuros($pesos);

// Mostrar resultados
echo "Monto en pesos: $pesos <br>";
echo "En dólares: " . number_format($dolares, 2) . " USD <br>";
echo "En euros: " . number_format($euros, 2) . " EUR <br>";
?>
