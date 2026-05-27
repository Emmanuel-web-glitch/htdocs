<?php
// 1. Declarar arreglo asociativo
$usuario = array(
    "Nombre" => "Emmanuel",
    "Edad" => 19,
    "Email" => "@email.com",
    "Carrera" => "Ingeniería Informática"
);

// 2. Mostrar datos
echo "Nombre: " . $usuario["Nombre"] . "<br>";
echo "Edad: " . $usuario["Edad"] . "<br>";
echo "Email: " . $usuario["Email"] . "<br>";
echo "Carrera: " . $usuario["Carrera"] . "<br>";

// 3. Cambiar edad
$usuario["Edad"] = 20;

// 4. Agregar nuevo campo
$usuario["activo"] = true;

// 5. Mostrar arreglo completo
echo "<br>Array completo:<br>";
print_r($usuario);
?>