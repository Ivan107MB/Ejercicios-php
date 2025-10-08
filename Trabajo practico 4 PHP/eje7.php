<?php
echo "<h2>Generador de Contraseñas</h2>";

function generarPassword($longitud) {
    $caracteres = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
    $password = "";
    $ultimo = "";

    for ($i = 0; $i < $longitud; $i++) {
        do {
            $nuevo = $caracteres[rand(0, strlen($caracteres) - 1)];
        } while ($nuevo == $ultimo); // evitar caracteres repetidos consecutivos

        $password .= $nuevo;
        $ultimo = $nuevo;
    }

    return $password;
}

// Probamos con distintas longitudes
echo "Password de 8 caracteres: " . generarPassword(8) . "<br>";
echo "Password de 12 caracteres: " . generarPassword(12) . "<br>";
echo "Password de 16 caracteres: " . generarPassword(16) . "<br>";
?>
