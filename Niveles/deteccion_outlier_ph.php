<?php
// Paso 1: Generar el arreglo de pH
$nivelesPH = [];
for ($i = 0; $i < 13; $i++) {
    $nivelesPH[] = round(mt_rand(40, 75) / 10, 1);
}

// Guardar copia del arreglo original
$original = $nivelesPH;

// Paso 2: Calcular promedio original
$suma = array_sum($nivelesPH);
$promedioOriginal = $suma / count($nivelesPH);

// Paso 3: Encontrar el valor más distante
$mayorDistancia = 0;
$indiceMasDistante = 0;

foreach ($nivelesPH as $indice => $valor) {
    $distancia = abs($valor - $promedioOriginal);
    if ($distancia > $mayorDistancia) {
        $mayorDistancia = $distancia;
        $indiceMasDistante = $indice;
    }
}

// Paso 4: Invalidar ese valor
$valorDistante = $nivelesPH[$indiceMasDistante];
$nivelesPH[$indiceMasDistante] = -1;

// Paso 5: Calcular nuevo promedio sin el -1
$sumaNueva = 0;
$contador = 0;

foreach ($nivelesPH as $valor) {
    if ($valor != -1) {
        $sumaNueva += $valor;
        $contador++;
    }
}

$promedioNuevo = $sumaNueva / $contador;

// Mostrar resultados
echo "Niveles de pH originales: " . implode(", ", $original) . "<br>";
echo "Promedio original: $promedioOriginal<br>";
echo "Valor más distante: $valorDistante<br>";
echo "Niveles de pH con -1: " . implode(", ", $nivelesPH) . "<br>";
echo "Nuevo promedio: $promedioNuevo<br>";
?>  