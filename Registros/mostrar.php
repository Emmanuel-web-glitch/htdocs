<?php

// Nombre del archivo
$archivo = "asistentes.txt";

try {

    // Verificar si el archivo existe
    if (!file_exists($archivo)) {
        throw new Exception("El archivo no existe.");
    }

    // Abrir archivo en modo lectura
    $fp = fopen($archivo, "r");

    // Verificar apertura correcta
    if (!$fp) {
        throw new Exception("No se pudo abrir el archivo.");
    }

    // Mostrar lista ordenada HTML
    echo "<h2>Lista de asistentes</h2>";
    echo "<ol>";

    // Leer archivo línea por línea
    while (!feof($fp)) {

        $linea = fgets($fp);

        // Evitar líneas vacías
        if (trim($linea) != "") {

            // Mostrar línea de forma segura
            echo "<li>" . htmlspecialchars(trim($linea)) . "</li>";
        }
    }

    echo "</ol>";

    // Cerrar archivo
    fclose($fp);

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();
}

?>