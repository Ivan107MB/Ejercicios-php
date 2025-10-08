<?php

function esParOImpar($numero) {
  if ($numero % 2 == 0) {
    return "El número es par";
  } else {
    return "El número es impar";
  }
}

// Ejemplo de uso:
$miNumero = 7;
echo esParOImpar($miNumero); // Salida: El número es impar

$otroNumero = 10;
echo esParOImpar($otroNumero); // Salida: El número es par

?> 


