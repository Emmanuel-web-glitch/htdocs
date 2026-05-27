<?php
class Leon extends Animal {

    public function __construct($nombre, $edad) {
        parent::__construct($nombre, $edad, "Mamífero");
    }

    public function emitirSonido() {
        return "Ruge";
    }

    public function moverse() {
        return "Corre en cuatro patas";
    }

    public function alimentarse() {
        return "Come carne";
    }

    public function dormir() {
        return "Duerme muchas horas";
    }

    public function tipoAnimal() {
        return "Mamífero";
    }

    public function mostrarInfo() {
        echo $this . "<br>";
        echo "Sonido: " . $this->emitirSonido() . "<br>";
        echo "Movimiento: " . $this->moverse() . "<br>";
        echo "Alimentación: " . $this->alimentarse() . "<br>";
    }
}
?>