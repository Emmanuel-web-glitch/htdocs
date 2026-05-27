<?php
class Aguila extends Animal {

    public function __construct($nombre, $edad) {
        parent::__construct($nombre, $edad, "Ave");
    }

    public function emitirSonido() {
        return "Chilla";
    }

    public function moverse() {
        return "Vuela";
    }

    public function alimentarse() {
        return "Come pequeños animales";
    }

    public function dormir() {
        return "Duerme en nidos";
    }

    public function tipoAnimal() {
        return "Ave";
    }

    public function mostrarInfo() {
        echo $this . "<br>";
        echo "Sonido: " . $this->emitirSonido() . "<br>";
        echo "Movimiento: " . $this->moverse() . "<br>";
        echo "Alimentación: " . $this->alimentarse() . "<br>";
    }
}
?>