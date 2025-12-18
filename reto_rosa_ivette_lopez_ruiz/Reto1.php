<?php

// Función para procesar una cadena de datos y vaidar en base a criterios para retornar una respuesta en
// base a estos datos.
function procesarCadenaDeDatos(string $cadenadeDatos): string
{
    // Se divide la cadena de datos en base a "|".
    $datos = explode("|", $cadenadeDatos);
    $indiceDeDatos = [];

    foreach ($datos as $dato) {
        // Se obtienen las claves y valores de los datos y se agregan a un array asociativo.
        $valores = explode(":", $dato);
        $clave = $valores[0];
        $valor = $valores[1];
        $indiceDeDatos[$clave] = trim($valor);
    }

    // Se utilizan las siguientes variables para poder determinar la respuesta a devolver
    $contadorDeDatosInvalidos = 0;
    $existeZipcodeOStatus = false;

    // Se valida que exista y que debe de tener mas de 5 caracteres.
    if (!isset($indiceDeDatos['name']) || strlen($indiceDeDatos['name']) < 5) {
        $contadorDeDatosInvalidos++;
    }

    // Se valida que exista y que debe ser mayor e igual a 18.
    if (!isset($indiceDeDatos['age']) || $indiceDeDatos['age'] < 18) {
        $contadorDeDatosInvalidos++;
    }

    // Se valida que exista y que debe de tener mas de 5 caracteres.
    if (!isset($indiceDeDatos['state']) || strlen($indiceDeDatos['state']) < 5) {
        $contadorDeDatosInvalidos++;
    }

    // Se valida si es que existe y debe de tener 5 digitos.
    if (isset($indiceDeDatos['zipcode'])) {
        if (!preg_match('/^\d{5}$/', $indiceDeDatos['zipcode'])) {
            $contadorDeDatosInvalidos++;
        } else {
            // Es un zipcode valido para mostrar version "4.0".
            $existeZipcodeOStatus = true;
        }
    }

    // Se valida si es que existe y el valor debe ser "soltero o casado".
    if (isset($indiceDeDatos['status'])) {
        if (!in_array(strtolower($indiceDeDatos['status']), ['soltero', 'casado'], true)) {
            $contadorDeDatosInvalidos++;
        } else {
            // Es un status valido para mostrar version "4.0".
            $existeZipcodeOStatus = true;
        }
    }

    // Devolución de las respuestas en base a la variables declaradas.
    $version = $existeZipcodeOStatus ? '4.0' : '3.3';
    $resultado = $contadorDeDatosInvalidos > 0 ? "Error" : "Success";
    return "Version {$version}|{$resultado}";
}


echo "Correctos\n";
echo procesarCadenaDeDatos("name:Andrea|age:29|state:Jalisco|zipcode:44100|status:Soltero") . "\n";
echo procesarCadenaDeDatos("name:PedroL|age:22|state:Nayarit") . "\n";

echo "\nIncorrectos\n";
echo procesarCadenaDeDatos("name:Ana|age:19|state:Yucatán|zipcode:1234|status:Casado") . "\n";
echo procesarCadenaDeDatos("name:Roberto|age:17|state:Sonora|status:Soltero") . "\n";
echo procesarCadenaDeDatos("name:Elisa|age:30|state:DF|zipcode:99999|status:divorciado") . "\n";








