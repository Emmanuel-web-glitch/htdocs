<?php

// Clase Producto
class Producto {

    // Atributos privados
    private $nombre;
    private $categoria;
    private $precio;
    private $stock;

    // Constructor
    public function __construct($nombre, $categoria, $precio, $stock) {

        $this->nombre = $nombre;
        $this->categoria = $categoria;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    // Métodos GET
    public function getNombre() {
        return $this->nombre;
    }

    public function getCategoria() {
        return $this->categoria;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getStock() {
        return $this->stock;
    }

    // Método getInfo()
    public function getInfo() {

        return "Nombre: " . $this->nombre .
               " | Categoría: " . $this->categoria .
               " | Precio: $" . $this->precio .
               " | Stock: " . $this->stock;
    }

    // Guardar en archivo
    public function guardarEnArchivo($ruta) {

        $linea = $this->nombre . "|" .
                  $this->categoria . "|" .
                  $this->precio . "|" .
                  $this->stock . PHP_EOL;

        file_put_contents($ruta, $linea, FILE_APPEND);
    }
}

// Arreglo de objetos Producto
$productos = [

    new Producto("Laptop", "Electrónica", 15000, 5),
    new Producto("Mouse", "Accesorios", 350, 20),
    new Producto("Teclado", "Accesorios", 800, 10),
    new Producto("Monitor", "Electrónica", 4200, 7),
    new Producto("USB", "Almacenamiento", 200, 30)
];

// Limpiar archivo antes de guardar
file_put_contents("productos.txt", "");

// Recorrer arreglo
foreach ($productos as $producto) {

    // Mostrar información
    echo $producto->getInfo() . "<br>";

    // Guardar en archivo
    $producto->guardarEnArchivo("productos.txt");
}

?>