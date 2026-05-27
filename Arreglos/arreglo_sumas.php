<?php

// 1. Crear arreglo con 15 números aleatorios
$misNumeros = [];

for ($i = 0; $i < 15; $i++) {
    $misNumeros[$i] = rand(1, 100);
}

// 2. Mostrar el arreglo de tres formas

// a) print_r
echo "Arreglo con print_r:<br>";
print_r($misNumeros);
echo "<br><br>";

// b) foreach
echo "Arreglo con foreach:<br>";
foreach ($misNumeros as $numero) {
    echo $numero . " ";
}
echo "<br><br>";

// c) for
echo "Arreglo con for:<br>";
for ($i = 0; $i < count($misNumeros); $i++) {
    echo $misNumeros[$i] . " ";
}
echo "<br><br>";

// 3. Funciones

// a) Suma total
function suma_total(array $numeros): int {
    $suma = 0;
    foreach ($numeros as $numero) {
        $suma += $numero;
    }
    return $suma;
}

// b) Suma índices pares
function suma_pares(array $numeros): int {
    $suma = 0;
    for ($i = 0; $i < count($numeros); $i += 2) {
        $suma += $numeros[$i];
    }
    return $suma;
}

// c) Suma índices impares
function suma_impares(array $numeros): int {
    $suma = 0;
    for ($i = 1; $i < count($numeros); $i += 2) {
        $suma += $numeros[$i];
    }
    return $suma;
}

// Mostrar resultados
echo "Suma total: " . suma_total($misNumeros) . "<br>";
echo "Suma en índices pares: " . suma_pares($misNumeros) . "<br>";
echo "Suma en índices impares: " . suma_impares($misNumeros) . "<br>";

?>