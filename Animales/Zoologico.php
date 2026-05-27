<?php
require_once "Animal.php";
require_once "Leon.php";
require_once "Aguila.php";
require_once "Tiburon.php";

$animales = [
    new Leon("Simba", 5),
    new Aguila("Sky", 3),
    new Tiburon("Bruce", 8)
];

foreach ($animales as $animal) {
    $animal->mostrarInfo();
    echo "<hr>";
}
?>