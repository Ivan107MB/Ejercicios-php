<?php
// Función que devuelve el mayor de tres números
function mayorDeTres($a, $b, $c) {
    $mayor = $a;

    if ($b > $mayor) {
        $mayor = $b;
    }
    if ($c > $mayor) {
        $mayor = $c;
    }

    return $mayor;
}

// Probando la función con distintos valores
echo "Mayor entre (10, 25, 7): " . mayorDeTres(10, 25, 7) . "<br>";
echo "Mayor entre (3, 2, 1): " . mayorDeTres(3, 2, 1) . "<br>";
echo "Mayor entre (-5, -2, -10): " . mayorDeTres(-5, -2, -10) . "<br>";
echo "Mayor entre (100, 100, 99): " . mayorDeTres(100, 100, 99) . "<br>";
?>
    