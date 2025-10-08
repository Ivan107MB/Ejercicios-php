<?php
echo "<h2>Buscador de Nombres</h2>";
// Array con 10 nombres
$nombres = ["Juan", "María", "Carlos", "Ana", "Luis", "Sofía", "Miguel", "Elena", "Raúl", "Lucía"];

// Nombre a buscar (ejemplo)
$buscar = "ana";

$encontrado = false;
foreach ($nombres as $pos => $nombre) {
    if (strtolower($nombre) == strtolower($buscar)) {
        echo "El nombre '$buscar' fue encontrado en la posición $pos.<br>";
        $encontrado = true;
    }
}

if (!$encontrado) {
    echo "El nombre '$buscar' no fue encontrado.<br>";
}
?>
