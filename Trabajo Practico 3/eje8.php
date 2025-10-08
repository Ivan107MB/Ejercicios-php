<?php
// Función para convertir Celsius a Fahrenheit
function celsiusAFahrenheit($c) {
    return ($c * 9/5) + 32;
}

// Función para convertir Celsius a Kelvin
function celsiusAKelvin($c) {
    return $c + 273.15;
}

// Temperatura ingresada (ejemplo fijo)
$celsius = 25;

// Llamamos a las funciones
$fahrenheit = celsiusAFahrenheit($celsius);
$kelvin = celsiusAKelvin($celsius);

// Mostramos resultados
echo "<h2>Conversión de Temperaturas</h2>";
echo "Temperatura en Celsius: $celsius °C <br>";
echo "En Fahrenheit: $fahrenheit °F <br>";
echo "En Kelvin: $kelvin K <br>";
?>
