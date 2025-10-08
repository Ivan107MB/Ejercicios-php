<?php

echo "ejercicio 1: Operaciones con fechas <br> <br>";

echo "la fecha de hoy es: " . date(format: "d/m/Y") . "<br>";

$hoy = new DateTime();
$fda = new DateTime("2025-12-31"); 
$dias = $hoy->diff($fda)->days;   

echo "Faltan: " . $dias . " días para fin de año <br>";

function calculoEdad($fechaNac){
    $hoy = new DateTime(); 
    $edad = $hoy->diff($fechaNac)->y;
    return "La persona tiene: " . $edad . " años. <br> <br>"; 
}

$Nac = new DateTime("2006-12-05");
echo calculoEdad($Nac);

echo "ejercicio 2: Buscador simple <br> <br>";

function buscador($b){
    $nombres = ["matias","santiago","dulce","ulices","isabela","facundo","lola","nora","alberto","lautaro"];

    $buscar = array_search($b, $nombres);

    if($buscar === false){
        return "No se encontró el nombre en el arreglo <br>";
    }else{
        return "El nombre es parte del arreglo <br>";
    }
}

$buscar1 = "matias";
echo buscador($buscar1);

$buscar2 = "lucia";
echo buscador($buscar2);

echo "<br>";

echo "ejercicio 3: Palíndromos <br>";

function esPalindromo($texto){
    $invertido = strrev($texto);
    if($texto===$invertido){
        echo "es palindromo <br>";
    }else{
        echo "no es palindromo <br>";
    }
}
$p1 = "anna";
$p2 = "watafak";

echo esPalindromo($p1);
echo esPalindromo($p2);

echo "<br>";

echo "ejercicio 4: Matrices <br>";
$arreglo = []; 

for ($j = 0; $j < 4; $j++) {
    $fila = []; 
    for ($i = 0; $i < 4; $i++) {
        $fila[] = rand(1, 50); 
        $suma += $fila[$i];
    }
    $arreglo[] = $fila; 
}

foreach ($arreglo as $f) {
    echo implode(", ", $f) . "<br>";
}

echo "La suma de todos los elementos es: ". $suma . "<br>";

echo "<br>";

echo "ejercicio 5: Contador de palabras <br>";

function ContadorPalabras($f){
    echo " \" " . $f . " \" <br>";
    echo "la cantidad de caracteres es: ". strlen($f) . "<br>";
    echo "la cantidad de palabras es: ". str_word_count($f) . "<br>";
}

$frase = "Hola, buen dia ";
ContadorPalabras($frase);

echo "<br>";

echo "ejercicio 6: Conversor de monedas <br>";

function ConversorMonedas($pesos){
    $dolares = $pesos * 1376;
    $euros = $pesos * 1603;

    echo "En dolares: " . $dolares . "<br>";
    echo "En euros: " . $euros . "<br>";

}

$valor = $_POST['vp'];

echo ConversorMonedas($valor);

echo "<br>";

echo "ejercicio 7: Generador de contraseñas <br>";

function generarPassword($password){
    if(strlen($password) >= 8 && preg_match('/[A-Z]/', $password)){
        echo "contraseña valida <br>";
    }else{
        echo "contraseña no es valida, intente de nuevo <br>";
    }
}

$p = "A12ws3ed4r";
$p2 = "holaAA";
generarPassword($p);
generarPassword($p2);

echo "<br>";

echo "ejercicio 8: Juego de adivinanza <br>";

function adivinar($num){
    $numeroaleatorio = rand(1, 50);
    if($numeroaleatorio === $num){
        echo "usted ha acertado <br>";
    }else{
        if($num>$numeroaleatorio){
            echo "el numero es mas bajo";
        }else if($num<$numeroaleatorio){
            echo "el numero es mas alto";
        }
    }
}

adivinar(10);

echo "<br>";

echo "ejercicio 9: Ordenamiento manual <br>";

$numeros = [];
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

echo "Antes de ordenar: " . implode(", ", $numeros) . "<br>";

$n = count($numeros);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($numeros[$j] > $numeros[$j + 1]) {
            $temp = $numeros[$j];
            $numeros[$j] = $numeros[$j + 1];
            $numeros[$j + 1] = $temp;
        }
    }
}

echo "<br>";

echo "ejercicio 10: Contador de vocales y consonantes <br>";

$frase = "Este es un ejemplo de cadena en PHP";

$texto = strtolower(str_replace(" ", "", $frase));

$vocales = 0;
$consonantes = 0;

for ($i = 0; $i < strlen($texto); $i++) {
    $letra = $texto[$i];
    if (ctype_alpha($letra)) { // Solo letras
        if (in_array($letra, ['a','e','i','o','u'])) {
            $vocales++;
        } else {
            $consonantes++;
        }
    }
}

$total = $vocales + $consonantes;
$porcV = $total > 0 ? ($vocales / $total) * 100 : 0;
$porcC = $total > 0 ? ($consonantes / $total) * 100 : 0;

echo "Frase: \"$frase\"<br>";
echo "Vocales: $vocales (" . number_format($porcV, 2) . "%)<br>";
echo "Consonantes: $consonantes (" . number_format($porcC, 2) . "%)<br>";


?>

<!-- /opt/lampp/htdocs/tp1/tp4.php -->