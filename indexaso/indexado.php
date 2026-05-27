<?php
// 1. Declarar arreglo
$colores = array("Rojo", "Azul", "Verde", "Amarillo", "Morado");

// 2. Mostrar todos los colores
echo "Colores: ";
foreach ($colores as $color) {
    echo $color . ", ";
}

// 3. Mostrar primer y último color
echo "<br>Primer color: " . $colores[0];
echo "<br>Último color: " . $colores[count($colores) - 1];

// 4. Mostrar cantidad total
echo "<br>Cantidad total de colores: " . count($colores);
?>