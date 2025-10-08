<?php
echo "<h3>ACT 1: Números primos en un rango</h3>";

function esPrimo($num) {
if ($num < 2 || $num % 2 == 0){
return false;
} else {
return true;
}

}

if (isset($_POST['inicio']) && isset($_POST['fin'])) {
$inicio = (int) $_POST['inicio'];
$fin = (int) $_POST['fin'];

$primos = [];
for ($i = $inicio; $i <= $fin; $i++) {
if (esPrimo($i)) {
$primos[] = $i;
}
}

echo "Números primos entre $inicio y $fin". "<br>";
echo implode(", ", $primos) . "<br>";
echo "Cantidad de números primos encontrados: " . count($primos);
}
?>

<form method="post">
Número inicial: <input type="number" name="inicio" required><br>
Número final: <input type="number" name="fin" required><br><br>
<button type="submit">Calcular</button>
</form>

<?php

echo "<h3>ACT 2: Analizador de clima</h3>";

$temperaturas = [30, 28, 25, 20, 18, 15, 10, 12, 16, 22, 26, 29];

$meses = [
"Enero", "Febrero", "Marzo", "Abril",
"Mayo", "Junio", "Julio", "Agosto",
"Septiembre", "Octubre", "Noviembre", "Diciembre"
];

$maxTemp = max($temperaturas);
$minTemp = min($temperaturas);

$mesMax = $meses[array_search($maxTemp, $temperaturas)];
$mesMin = $meses[array_search($minTemp, $temperaturas)];

$promedio = array_sum($temperaturas) / count($temperaturas);

echo "Temperatura máxima: $maxTemp °C en $mesMax<br>";
echo "Temperatura mínima: $minTemp °C en $mesMin<br>";
echo "Promedio anual: " . round($promedio) . " °C<br>";


echo "<h3>ACT 3: Conversor de sistema numérico</h3>";

if (isset($_POST['decimal'])) {
$decimal = (int) $_POST['decimal'];

echo "El numero ". $decimal. " en binario se escribe: ". decbin($decimal). "<br>";
echo "El numero ". $decimal. " en octal se escribe: ". decoct($decimal). "<br>";
echo "El numero ". $decimal. " en hexadecimal se escribe: ". dechex($decimal). "<br>";
}

?>

<form method="post">
Número en Decimal: <input type="number" name="decimal" required><br>
<button type="submit">Calcular</button>
</form>

<?php

echo "<h3>ACT 4: Generador de tabla de multiplicar dinámica</h3>". "<br>";

if (isset($_POST['tabla'])) {
$multiplo = (int) $_POST['tabla'];

for($i = 0; $i < 11; $i++){
echo $multiplo. " x ". $i. " = ". ($multiplo * $i). "<br>";
}
}

?>

<form method="post">
Tabla del: <input type="number" name="tabla" required max="12" min="1"><br>
<button type="submit">Calcular</button>
</form>



<?php
session_start();

echo "<h3>ACT 5: Validador de direcciones de email</h3><br>";

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $permitidos = ["gmail.com", "hotmail.com", "yahoo.com"];

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $dominio = substr(strrchr($email, "@"), 1);

        if (in_array($dominio, $permitidos)) {
            echo "El email $email es válido y pertenece a un dominio permitido.<br>";
        } else {
            echo "El email $email es válido pero el dominio no está permitido.<br>";
        }
    } else {
        echo "El email ingresado no tiene un formato válido.<br>";
    }
}
?>

<form method="post">
Email: <input type="email" name="email" required><br>
<button type="submit">Validar</button>
</form>

<?php

echo "<h3>ACT 6: Calculadora de IMC</h3><br>";

if (isset($_POST['peso']) && isset($_POST['altura'])) {
    $peso = (float) $_POST['peso'];
    $altura = (float) $_POST['altura'];

    if ($peso > 0 && $altura > 0) {
        $imc = $peso / ($altura * $altura);

        echo "Tu IMC es: " . round($imc, 2) . "<br>";

        if ($imc < 18.5) {
            echo "Categoría: Bajo peso<br>";
        } elseif ($imc < 24.9) {
            echo "Categoría: Normal<br>";
        } elseif ($imc < 29.9) {
            echo "Categoría: Sobrepeso<br>";
        } else {
            echo "Categoría: Obesidad<br>";
        }
    }
}
?>

<form method="post">
Peso (kg): <input type="number" step="0.1" name="peso" required><br>
Altura (m): <input type="number" step="0.01" name="altura" required><br>
<button type="submit">Calcular</button>
</form>

<?php

echo "<h3>ACT 7: Codificador y decodificador de texto</h3><br>";

if (isset($_POST['texto'])) {
    $texto = $_POST['texto'];
    $codificado = base64_encode($texto);
    echo "Texto codificado en Base64: $codificado<br>";
}

if (isset($_POST['decodificado'])) {
    $textoDeco = $_POST['decodificado'];
    $decodificado = base64_decode($textoDeco);
    echo "Texto decodificado: $decodificado<br>";
}
?>

<form method="post">
Texto a codificar: <input type="text" name="texto"><br>
<button type="submit">Codificar</button>
</form>

<form method="post">
Texto a decodificar (Base64): <input type="text" name="decodificado"><br>
<button type="submit">Decodificar</button>
</form>

<?php

echo "<h3>ACT 8: Creador de lista de tareas</h3><br>";

echo "me rindo en la vida";

?>

<form method="post">
Nueva tarea: <input type="text" name="tarea" required><br>
<button type="submit">Agregar</button>
</form>

<?php

echo "<h3>ACT 9: Calculadora de propinas</h3><br>";

if (isset($_POST['cuenta']) && isset($_POST['propina'])) {
    $cuenta = (float) $_POST['cuenta'];
    $porcentaje = (float) $_POST['propina'];

    $montoPropina = $cuenta * ($porcentaje / 100);
    $total = $cuenta + $montoPropina;

    echo "Monto de la cuenta: $" . number_format($cuenta, 2, ',', '.') . "<br>";
    echo "Propina ($porcentaje%): $" . number_format($montoPropina, 2, ',', '.') . "<br>";
    echo "Total a pagar: $" . number_format($total, 2, ',', '.') . "<br>";
}
?>

<form method="post">
Monto de la cuenta: <input type="number" step="0.01" name="cuenta" required><br>
Porcentaje de propina: <input type="number" step="1" name="propina" required><br>
<button type="submit">Calcular</button>
</form>

<?php

echo "<h3>ACT 10: Simulador de lanzamiento de dados</h3><br>";

if (isset($_POST['lanzar'])) {
    $dado1 = rand(1, 6);
    $dado2 = rand(1, 6);
    $suma = $dado1 + $dado2;

    echo "Dado 1: $dado1<br>";
    echo "Dado 2: $dado2<br>";
    echo "Suma: $suma<br>";

    if ($dado1 == $dado2) {
        echo "¡Doble!<br>";
    }
}
?>

<form method="post">
<button type="submit" name="lanzar">Lanzar</button>
</form>

