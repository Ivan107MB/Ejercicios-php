<?php
// Creamos un array multidimensional con 5 alumnos
$alumnos = [
    ["nombre" => "Juan", "edad" => 17, "nota" => 8.5],
    ["nombre" => "María", "edad" => 16, "nota" => 9.0],
    ["nombre" => "Luis", "edad" => 18, "nota" => 7.2],
    ["nombre" => "Ana", "edad" => 17, "nota" => 6.8],
    ["nombre" => "Sofía", "edad" => 16, "nota" => 9.5]
];

// Variable para acumular las notas
$sumaNotas = 0;

// Mostramos los datos en una tabla HTML
echo "<h2>Listado de Alumnos</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Nombre</th><th>Edad</th><th>Nota</th></tr>";

foreach ($alumnos as $alumno) {
    echo "<tr>";
    echo "<td>" . $alumno["nombre"] . "</td>";
    echo "<td>" . $alumno["edad"] . "</td>";
    echo "<td>" . $alumno["nota"] . "</td>";
    echo "</tr>";

    // Sumamos las notas para después calcular el promedio
    $sumaNotas += $alumno["nota"];
}

echo "</table>";

// Calculamos el promedio
$promedio = $sumaNotas / count($alumnos);
echo "<p><b>Promedio de las notas:</b> " . round($promedio, 2) . "</p>";
?>
