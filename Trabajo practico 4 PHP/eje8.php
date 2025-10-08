<?php
echo "<h2>Juego: Adivina el Número</h2>";

// Número aleatorio entre 1 y 50
$numeroSecreto = rand(1, 50);

// Simulación de intento del usuario (ejemplo fijo)
$intento = 30; // en un proyecto real se tomaría de $_POST

if ($intento < $numeroSecreto) {
    echo "El número es mayor que $intento <br>";
} elseif ($intento > $numeroSecreto) {
    echo "El número es menor que $intento <br>";
} else {
    echo "¡Felicidades! Adivinaste el número: $numeroSecreto <br>";
}

// Nota: En un ejercicio real, usarías un formulario HTML y $_POST para recibir el intento del usuario.
?>
