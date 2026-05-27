<?php
class Tiburon extends Animal {

    public function __construct($nombre, $edad) {
        parent::__construct($nombre, $edad, "Pez");
    }

    public function emitirSonido() {
        return "No emite sonido";
    }

    public function moverse() {
        return "Nada";
    }

    public function alimentarse() {
        return "Come peces";
    }

    public function dormir() {
        return "Nada mientras duerme";
    }

    public function tipoAnimal() {
        return "Pez";
    }

    public function mostrarInfo() {
        echo $this . "<br>";
        echo "Sonido: " . $this->emitirSonido() . "<br>";
        echo "Movimiento: " . $this->moverse() . "<br>";
        echo "Alimentación: " . $this->alimentarse() . "<br>";
    }
}
?>