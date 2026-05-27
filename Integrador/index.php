<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>
</head>
<body>

<h2>Registro de productos</h2>

<form action="procesar.php" method="POST">
    
    <?php for ($i = 0; $i < 5; $i++) { ?>
        <label>Producto <?php echo $i + 1; ?>:</label><br>
        <input type="text" name="productos[]" required><br>

        <label>Precio:</label><br>
        <input type="number" name="precios[]" step="0.01" min="0" required><br><br>
    <?php } ?>

    <button type="submit">Enviar</button>
</form>

</body>
</html>