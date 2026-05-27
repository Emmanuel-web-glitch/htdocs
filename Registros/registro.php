<?php

// Arreglo inicial de asistentes
$nombres = [
    "María López",
    "Juan Pérez",
    "Carlos García",
    "Ana Torres",
    "Luis Sánchez"
];

$archivoNombre = "asistentes.txt";

try {

    // Abrir archivo y escribir arreglo inicial
    $archivo = fopen($archivoNombre, "w");

    if (!$archivo) {
        throw new Exception("No se pudo abrir el archivo.");
    }

    // Escribir nombres del arreglo
    foreach ($nombres as $nombre) {
        fwrite($archivo, $nombre . PHP_EOL);
    }

    fclose($archivo);

} catch (Exception $e) {

    echo "Error: " . $e->getMessage();
}

// DESAFÍO
// Agregar nombres desde formulario

if (isset($_POST['guardar'])) {

    $nuevoNombre = $_POST['nombre'];

    try {

        $archivo = fopen($archivoNombre, "a");

        if (!$archivo) {
            throw new Exception("No se pudo abrir el archivo.");
        }

        fwrite($archivo, $nuevoNombre . PHP_EOL);

        fclose($archivo);

        echo "Nombre guardado correctamente.";

    } catch (Exception $e) {

        echo "Error: " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro de asistentes</title>
</head>
<body>

<h2>Registrar asistente</h2>

<form method="POST">

    <input type="text" name="nombre" placeholder="Ingresa un nombre" required>

    <button type="submit" name="guardar">
        Guardar
    </button>

</form>

</body>
</html>