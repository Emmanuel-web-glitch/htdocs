<?php

// Recibir datos
$productos = $_POST['productos'];
$precios = $_POST['precios'];

// Calcular total
$total = array_sum($precios);

// Calcular promedio
$promedio = $total / count($precios);

// Producto más caro
$maxPrecio = max($precios);
$indiceMax = array_search($maxPrecio, $precios);
$productoCaro = $productos[$indiceMax];

// Producto más barato
$minPrecio = min($precios);
$indiceMin = array_search($minPrecio, $precios);
$productoBarato = $productos[$indiceMin];

// Enviar datos a resultados.php
include("resultados.php");

?>