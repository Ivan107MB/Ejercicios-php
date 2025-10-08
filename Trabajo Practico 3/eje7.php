<?php
// Función para validar un email
function validarEmail($email) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    } else {
        return false;
    }
}

// Probamos con varios correos
$emails = ["echegaraygaelchegaray@gmail.com", "lsivanbeniteze16@gmail.com", "prueba@outlook.com", "usuario@@gmail.com"];

echo "<h2>Validación de Emails</h2>";
foreach ($emails as $e) {
    if (validarEmail($e)) {
        echo "$e es válido <br>";
    } else {
        echo "$e NO es válido <br>";
    }
}
?>
