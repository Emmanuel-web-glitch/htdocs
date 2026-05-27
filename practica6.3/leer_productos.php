<?php

// Clase Producto
class Producto {

    private $nombre;
    private $categoria;
    private $precio;
    private $stock;

    public function __construct($nombre, $categoria, $precio, $stock) {

        $this->nombre = $nombre;
        $this->categoria = $categoria;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getInfo() {

        return "Nombre: " . $this->nombre .
               " | Categoría: " . $this->categoria .
               " | Precio: $" . $this->precio .
               " | Stock: " . $this->stock;
    }
}

// Función para leer productos
function leerProductosDesdeArchivo($ruta) {

    $productos = [];

    // Verificar existencia
    if (file_exists($ruta)) {

        // Leer líneas
        $lineas = file($ruta, FILE_IGNORE_NEW_LINES);

        foreach ($lineas as $linea) {

            // Separar datos
            list($nombre, $categoria, $precio, $stock) = explode("|", $linea);

            // Crear objeto
            $productos[] = new Producto(
                $nombre,
                $categoria,
                $precio,
                $stock
            );
        }
    }

    return $productos;
}

// Obtener productos
$productosLeidos = leerProductosDesdeArchivo("productos.txt");

// Mostrar productos
foreach ($productosLeidos as $producto) {

    echo $producto->getInfo() . "<br>";
}

?>