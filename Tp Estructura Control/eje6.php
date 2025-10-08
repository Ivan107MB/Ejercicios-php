<?php
function contarEdades($edades) {
    $conteo = [
        'mayores' => 0,
        'menores' => 0
    ];

    foreach ($edades as $edad) {
        if ($edad >= 18) {
            $conteo['mayores']++;
        } else {
            $conteo['menores']++;
        }
    }

    return $conteo;
}

$lista_de_edades = [22, 15, 30, 17, 45, 12, 18, 25];

$resultado = contarEdades($lista_de_edades);

echo "Mayores de edad: " . $resultado['mayores'] . "\n";
echo "Menores de edad: " . $resultado['menores'] . "\n";
?>