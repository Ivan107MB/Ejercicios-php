<?php
// Mostrar la fecha actual en formato día/mes/año
echo "<h2>Operaciones con Fechas</h2>";
$fechaActual = date("d/m/Y");
echo "La fecha actual es: $fechaActual <br>";

// Calcular cuántos días faltan para fin de año
$hoy = strtotime(date("Y-m-d")); // fecha de hoy
$finAnio = strtotime("31-12-" . date("Y")); // 31 de diciembre
$diasFaltan = ($finAnio - $hoy) / 86400; // 86400 = segundos en un día
echo "Faltan $diasFaltan días para fin de año <br>";

// Calcular edad (ejemplo con fecha fija)
$fechaNacimiento = "2007-09-15";
$edad = date("Y") - date("Y", strtotime($fechaNacimiento));
echo "Si naciste el $fechaNacimiento, tu edad es: $edad años <br>";
?>
