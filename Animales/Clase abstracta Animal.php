<?php
abstract class Animal {
    protected $nombre;
    protected $edad;
    protected $tipo;

    public function __construct($nombre, $edad, $tipo) {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->tipo = $tipo;
    }

    // Getters y Setters
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getEdad() { return $this->edad; }
    public function setEdad($edad) { $this->edad = $edad; }

    public function getTipo() { return $this->tipo; }
    public function setTipo($tipo) { $this->tipo = $tipo; }

    // Métodos abstractos
    abstract public function emitirSonido();
    abstract public function moverse();
    abstract public function alimentarse();
    abstract public function dormir();
    abstract public function tipoAnimal();
    abstract public function mostrarInfo();

    public function __toString() {
        return "Nombre: {$this->nombre}, Edad: {$this->edad}, Tipo: {$this->tipo}";
    }
}
?>