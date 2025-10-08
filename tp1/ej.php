<?php $nombre = "Lucas"; $edad = 16; echo "Hola, mi nombre es " . $nombre . " y
tengo " . $edad . " años."; ?>

<?php $a = 5; $b = 3; $suma = $a + $b; echo "La suma de $a y $b es $suma"; ?>

<?php $nota = 7; if ($nota >= 6) { echo "Aprobado"; } else { echo "Desaprobado"; }
?>

<?php for ($i = 1; $i <= 5; $i++) { echo "Número: $i <br>"; } ?>

<!-- formulario.html <form action="respuesta.php" method="post"> Nombre: <input
type="text" name="nombre"> <input type="submit" value="Enviar"> </form> //rsp <?php $nombre = $_POST["nombre"]; echo "Hola, $nombre!"; ?> -->

<?php $colores = ["Rojo", "Verde", "Azul"]; echo $colores[0]; // Muestra "Rojo" ?>

<?php $i = 1; while ($i <= 5) { echo "Contador: $i <br>"; $i++; } ?>

<?php function saludar($nombre) { return "Hola, " . $nombre; } echo
saludar("Carla"); ?>

<?php $persona = [ "nombre" => "Julián", "edad" => 20, "ciudad" => "Rosario" ]; echo
"Nombre: " . $persona["nombre"]; ?>

<?php
// Este es un comentario de una línea
/*
Este es un comentario
de varias líneas
*/
echo "Comentarios listos.";
?>

<?php
echo "Bienvenidos a PHP<br>";
echo "Estamos aprendiendo a programar.";
?>

<?php
$nombre = "Lucía";
$edad = 17;
echo "Hola, mi nombre es $nombre y tengo $edad años.";
?>

<?php
$curso = "Programación Web";
echo "Estoy cursando " . $curso . " en 6° año.";
?>

<?php
$num1 = 10;
$num2 = 5;
echo "Suma: " . ($num1 + $num2) . "<br>";
echo "Resta: " . ($num1 - $num2) . "<br>";
echo "Multiplicación: " . ($num1 * $num2) . "<br>";
echo "División: " . ($num1 / $num2);
?>

<?php
$nombre = "Ana";
$edad = 18;
$activo = true;
var_dump($nombre);
var_dump($edad);
var_dump($activo);
?>

<?php
$curso = "PHP";
echo 'Estoy aprendiendo $curso<br>'; // No muestra el valor
echo "Estoy aprendiendo $curso"; // Sí muestra el valor
?>

<?php 
$nombre = readline("ingrese su nombre");
echo $nombre
?>