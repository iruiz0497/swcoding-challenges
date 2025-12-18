<?php

// Función para validar números enteros y sumarlos si son válidos.
function sumarNumeros($a, $b): string
{
    // Se valida que sean enteros.
    $aEsEntero = is_integer($a);
    $bEsEntero = is_integer($b);

    if (!$aEsEntero || !$bEsEntero) {
        return "Ambos parámetros deben ser números enteros.";
    }

    // Se realiza la suma de los enteros válidos.
    $resultado = $a + $b;
    return "El resultado de la suma es: {$resultado} SW";
}

echo "Correctos\n";
echo sumarNumeros(5, 3) . "\n";
echo sumarNumeros(-10, 4) . "\n";
echo sumarNumeros(0, 0) . "\n";
echo sumarNumeros(123, 877) . "\n";

echo "Incorrectos\n";
echo sumarNumeros(5.5, 2) . "\n";
echo sumarNumeros("10", 5) . "\n";
echo sumarNumeros(8, null) . "\n";
echo sumarNumeros(true, 3) . "\n";
echo sumarNumeros([], (object)[]) . "\n";