# Reto de Programación

Hola, mi nombre es Rosa Ivete López Ruiz y realicé los retos de programación en PHP "8.1", estos retos los realicé
en base a mi lógica que detallaré a continuación.

## Reto 1

En el primer reto se debe de procesar una cadena de datos en el formato clave:valor|clave:valor|...
Por los cual primero separe en un array en base al caracter "|" para que dentro de un foreach poder crear un array
asociativo en base a carácter ":" y tener acceso inmediato a los valores en base a sus claves.

Posteriormente declare la variable "$contadorDeDatosInvalidos" esta me sirve para poder llevar la suma de las
validaciones fallidas debido a que si tiene mas de 0 debo de devolver "Error".

Declare la variable "$existeZipcodeOStatus" en donde me sirve, si es que existe zipcode o state y es válido indicar
la version "4.0"

Posteriormente realicé las validaciones en base a los criterios y realicé las validaciones para devolver la respuesta
correcta en base a lo solicitado.

## Reto 2

En el segundo reto se debe de crear una función para validar números enteros y sumarlos si es que estos son validos,
en php nos apoyamos del metodo is_integer() que nos proporciona una booleano como respuesta para indicar si es un
entero o no, posteriormente se válida que si uno de los dos no es entero se retorne el mensaje "Ambos parámetros deben
ser números enteros." si no entra en esta validación se realiza la suma de estos dos número enteros y se imprime el
resultado en el formato solicitado.