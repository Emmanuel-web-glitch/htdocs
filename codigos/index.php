<?php
require_once 'Docente.php';
require_once 'Alumno.php';

$docente1 = new Docente("Roberto", "Solis", "Robles", 45, "Sistemas", "M.C.", 15);
$docente2 = new Docente("Ana", "Lopez", "Martinez", 38, "Matemáticas", "Dr.", 10);

$alumno1 = new Alumno("Alonso", "Lira", "Espinoza", 20, "Sistemas", 9.3, 5);
$alumno2 = new Alumno("Maria", "Gomez", "Perez", 19, "Matemáticas", 8.7, 3);

// Más objetos
$docente3 = new Docente("Luis", "Ramirez", "Diaz", 50, "Fisica", "Dr.", 20);
$docente4 = new Docente("Carla", "Torres", "Lopez", 42, "Quimica", "M.C.", 12);

$alumno3 = new Alumno("Pedro", "Hernandez", "Lopez", 21, "Fisica", 8.5, 6);
$alumno4 = new Alumno("Sofia", "Martinez", "Ruiz", 18, "Quimica", 9.8, 2);

// Modificaciones
$docente1->cambiarGradoAcademico("Dr.");
$alumno1->cambiarPromedio(9.5);

// Mostrar resultados
echo $docente1->obtenerNombreCompleto() . "<br>";
echo $docente2->obtenerNombreCompleto() . "<br>";
echo $docente3->obtenerNombreCompleto() . "<br>";
echo $docente4->obtenerNombreCompleto() . "<br>";

echo "<br>";

echo $alumno1->obtenerNombreCompleto() . " - Promedio: " . $alumno1->obtenerPromedio() . "<br>";
echo $alumno2->obtenerNombreCompleto() . "<br>";
echo $alumno3->obtenerNombreCompleto() . "<br>";
echo $alumno4->obtenerNombreCompleto() . "<br>";
?>