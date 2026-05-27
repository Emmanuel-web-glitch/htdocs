<?php
if (!isset($productos, $precios, $total, $promedio, $productoCaro, $productoBarato, $maxPrecio, $minPrecio)) {
    echo "Error: Datos no disponibles.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            text-align: center;
        }

        h2 {
            color: #333;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 60%;
            background: white;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }

        th {
            background-color: #007BFF;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .caro {
            color: red;
            font-weight: bold;
        }

        .barato {
            color: green;
            font-weight: bold;
        }

        p {
            font-size: 18px;
        }
    </style>
</head>
<body>

<h2>Resultados del Inventario</h2>

<table>
    <tr>
        <th>Producto</th>
        <th>Precio</th>
    </tr>

    <?php for ($i = 0; $i < count($productos); $i++) { 
        
        // Determinar clase según precio
        if ($precios[$i] == $maxPrecio) {
            $clase = "caro";
        } elseif ($precios[$i] == $minPrecio) {
            $clase = "barato";
        } else {
            $clase = "";
        }
    ?>
        <tr>
            <td><?php echo htmlspecialchars($productos[$i]); ?></td>
            <td class="<?php echo $clase; ?>">
                $<?php echo number_format($precios[$i], 2); ?>
            </td>
        </tr>
    <?php } ?>

</table>

<br>

<p><strong>Total:</strong> $<?php echo number_format($total, 2); ?></p>
<p><strong>Promedio:</strong> $<?php echo number_format($promedio, 2); ?></p>
<p><strong>Producto más caro:</strong> <span class="caro"><?php echo htmlspecialchars($productoCaro); ?> ($<?php echo number_format($maxPrecio, 2); ?>)</span></p>
<p><strong>Producto más barato:</strong> <span class="barato"><?php echo htmlspecialchars($productoBarato); ?> ($<?php echo number_format($minPrecio, 2); ?>)</span></p>

</body>
</html>