<?php
declare(strict_types=1);

return [
    'lessons' => [
        [
            'id' => 'secuencia',
            'number' => '01',
            'title' => 'Secuencia',
            'tag' => 'Pensar en pasos',
            'goal' => 'Ordenar instrucciones para resolver un problema de principio a fin.',
            'summary' => 'La logica empieza cuando separas una tarea grande en acciones pequenas, claras y en el orden correcto.',
            'concepts' => [
                'Un programa ejecuta instrucciones de arriba hacia abajo.',
                'Cada linea debe tener una responsabilidad concreta.',
                'Antes de escribir codigo, conviene escribir el algoritmo en lenguaje natural.',
            ],
            'code' => <<<'PHP'
<?php
$nombre = "Ana";
$saludo = "Hola " . $nombre;

echo $saludo;
PHP,
            'challenge' => [
                'question' => 'Que imprime este codigo?',
                'answer' => 'Hola Ana',
                'hint' => 'Primero se guarda el nombre, luego se une con el texto "Hola ".',
            ],
        ],
        [
            'id' => 'variables',
            'number' => '02',
            'title' => 'Variables',
            'tag' => 'Guardar datos',
            'goal' => 'Usar nombres para recordar valores y operar con ellos.',
            'summary' => 'Una variable es una etiqueta para un dato. En PHP comienza con el simbolo $ y puede guardar texto, numeros, booleanos o listas.',
            'concepts' => [
                'Los nombres deben explicar que contiene el dato.',
                'El operador = asigna un valor, no compara.',
                'Puedes combinar variables con operadores matematicos o de texto.',
            ],
            'code' => <<<'PHP'
<?php
$precio = 12000;
$cantidad = 3;
$total = $precio * $cantidad;

echo $total;
PHP,
            'challenge' => [
                'question' => 'Que valor queda en $total?',
                'answer' => '36000',
                'hint' => 'Multiplica 12000 por 3.',
            ],
        ],
        [
            'id' => 'condicionales',
            'number' => '03',
            'title' => 'Condicionales',
            'tag' => 'Tomar decisiones',
            'goal' => 'Elegir una accion distinta segun una condicion.',
            'summary' => 'Con if, else if y else puedes hacer que el programa responda a distintas situaciones.',
            'concepts' => [
                'Una condicion produce verdadero o falso.',
                'Los comparadores mas comunes son >, <, >=, <=, == y !=.',
                'else cubre el caso que no cumplio las condiciones anteriores.',
            ],
            'code' => <<<'PHP'
<?php
$edad = 17;

if ($edad >= 18) {
    echo "Puede entrar";
} else {
    echo "Debe esperar";
}
PHP,
            'challenge' => [
                'question' => 'Que imprime el codigo cuando $edad vale 17?',
                'answer' => 'Debe esperar',
                'hint' => '17 no cumple la condicion $edad >= 18.',
            ],
        ],
        [
            'id' => 'bucles',
            'number' => '04',
            'title' => 'Bucles',
            'tag' => 'Repetir sin copiar',
            'goal' => 'Ejecutar una instruccion varias veces mientras cambia un contador o una condicion.',
            'summary' => 'Los bucles evitan repetir codigo. Son utiles para recorrer listas, contar intentos o crear tablas.',
            'concepts' => [
                'for se usa cuando conoces cuantas veces quieres repetir.',
                'while se usa cuando la repeticion depende de una condicion.',
                'El contador debe cambiar para que el bucle termine.',
            ],
            'code' => <<<'PHP'
<?php
for ($i = 1; $i <= 3; $i++) {
    echo $i . " ";
}
PHP,
            'challenge' => [
                'question' => 'Que salida produce este bucle?',
                'answer' => '1 2 3',
                'hint' => 'El contador empieza en 1 y termina cuando llega a 3.',
            ],
        ],
        [
            'id' => 'funciones',
            'number' => '05',
            'title' => 'Funciones',
            'tag' => 'Reutilizar ideas',
            'goal' => 'Encapsular una tarea con nombre, parametros y resultado.',
            'summary' => 'Una funcion convierte un bloque de logica en una herramienta reutilizable.',
            'concepts' => [
                'Los parametros son datos que recibe la funcion.',
                'return devuelve un resultado al lugar donde se llamo la funcion.',
                'Una buena funcion hace una sola cosa y tiene un nombre claro.',
            ],
            'code' => <<<'PHP'
<?php
function calcularDoble($numero) {
    return $numero * 2;
}

echo calcularDoble(8);
PHP,
            'challenge' => [
                'question' => 'Que imprime calcularDoble(8)?',
                'answer' => '16',
                'hint' => 'La funcion multiplica el numero recibido por 2.',
            ],
        ],
        [
            'id' => 'arrays',
            'number' => '06',
            'title' => 'Arrays',
            'tag' => 'Trabajar con listas',
            'goal' => 'Guardar varios valores relacionados en una sola estructura.',
            'summary' => 'Un array permite agrupar datos. Puedes recorrerlo con foreach para procesar cada elemento.',
            'concepts' => [
                'Los arrays indexados usan posiciones: 0, 1, 2...',
                'Los arrays asociativos usan claves con nombre.',
                'foreach es la forma mas clara de recorrer una lista en PHP.',
            ],
            'code' => <<<'PHP'
<?php
$notas = [4, 5, 3];
$suma = 0;

foreach ($notas as $nota) {
    $suma = $suma + $nota;
}

echo $suma;
PHP,
            'challenge' => [
                'question' => 'Cuanto vale $suma al final?',
                'answer' => '12',
                'hint' => 'Suma 4 + 5 + 3.',
            ],
        ],
    ],
    'projects' => [
        [
            'title' => 'Calculadora de promedio',
            'level' => 'Inicial',
            'steps' => ['Guardar 3 notas', 'Sumarlas', 'Dividir entre 3', 'Mostrar si aprueba'],
        ],
        [
            'title' => 'Tabla de multiplicar',
            'level' => 'Practica',
            'steps' => ['Elegir un numero', 'Crear un for del 1 al 10', 'Multiplicar', 'Imprimir cada linea'],
        ],
        [
            'title' => 'Registro simple',
            'level' => 'Reto',
            'steps' => ['Crear un array de personas', 'Recorrer con foreach', 'Filtrar mayores de edad', 'Mostrar resultados'],
        ],
    ],
];
