<?php
echo "1 ) <br> <br>";
function mayorDeTres($a, $b, $c) {
    $mayor = $a;
    if ($b > $mayor) {
        $mayor = $b;
    } else if ($c > $mayor) {
        $mayor = $c;
    }
    return "mayor: " . $mayor;
}

echo mayorDeTres(0, 200, 1) . "<br>";

echo "2 ) <br> <br>";
$alumno = [
    [ "nombre" => "Matias", "edad" => 20, "promedio" => 10 ],
    [ "nombre" => "Maria", "edad" => 20, "promedio" => 10 ],
    [ "nombre" => "Pedro", "edad" => 20, "promedio" => 10 ],
    [ "nombre" => "Juan", "edad" => 20, "promedio" => 10 ]
];

foreach ($alumno as $a) {
    echo $a["nombre"] . " - " . $a["edad"] . " - " . $a["promedio"] . "<br>";
}

echo "3 ) <br> <br>";

$cadena = "Programar en PHP es divertido";
echo "Longitud: " . strlen($cadena) . "<br>";
echo "Letra 'e' cantidad: " . substr_count($cadena, "e") . "<br>";
echo "Invertida esta es la cadena: " . strrev($cadena). "<br>";
echo "Mayúsculas: " . strtoupper($cadena). "<br>"."<br>" ;

echo "4 ) <br> <br>";

$numeros = [];
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

echo "Numeros: <br>";
foreach($numeros as $numero){
    echo $numero . "<br>";
}

echo "<br>";

echo "Números pares: <br>";
foreach ($numeros as $n) {
    if ($n % 2 == 0) {
        echo $n . " ";
    }
}
echo "<br>";

$mayor = max($numeros);
$menor = min($numeros);

echo "Mayor: $mayor <br>";
echo "Menor: $menor <br>";

echo "5 ) <br> <br>";
function factorial($n) {
    if ($n == 0 || $n == 1) {
        return 1;
    } else {
        return $n * factorial($n - 1);
    }
}

echo "5! = " . factorial(5) . "<br>";
echo "7! = " . factorial(7) . "<br> <br>";


echo "6 ) <br> <br>";



echo "7 ) <br> <br>";


function validarEmail($email) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
        echo "valido";
    } else {
        return false;
        echo "no valido";
    }
}

$email1 = "luceroluciacet@gmail.com";

echo validarEmail($email1) . "<br>";


echo "8 ) <br> <br> ";

function celsius_Fahrenheit($celsius) {
    return ($celsius * 9/5) + 32;
}

function celsius_Kelvin($celsius) {
    return $celsius + 273.15;
}

echo celsius_Fahrenheit(11);
echo celsius_Kelvin(22);

?>

<!-- /opt/lampp/htdocs/tp1/tp3.php -->

<!-- sudo /opt/lampp/lampp start -->

<!-- tp1/tp4.php -->

