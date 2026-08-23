<?php
// Incluimos tu archivo de conexión
include('conexion.php'); // Verifica si tu archivo se llama conexion.php o db.php

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock  = $_POST['stock'];

    // Insertamos el nuevo producto con su stock
    $sql = "INSERT INTO productos (nombre, precio, stock) VALUES ('$nombre', '$precio', '$stock')";
    
    if (mysqli_query($conn, $sql)) {
        $mensaje = "<div style='color: green;'>¡Producto registrado correctamente!</div>";
    } else {
        $mensaje = "<div style='color: red;'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto - Asadero Barcelona</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .form-container { width: 350px; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background-color: #28a745; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; border-radius: 5px; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Agregar Nuevo Producto</h2>
        <?php echo $mensaje; ?>
        <br>
        <form action="" method="POST">
            <div class="form-group">
                <label>Nombre del Producto (Plato/Jugo):</label>
                <input type="text" name="nombre" required placeholder="Ej: Pollo Asado / Jugo de Naranja">
            </div>

            <div class="form-group">
                <label>Precio ($):</label>
                <input type="number" step="0.01" name="precio" required placeholder="Ej: 3.50">
            </div>

            <div class="form-group">
                <label>Stock Inicial (Cantidad disponible):</label>
                <input type="number" name="stock" required placeholder="Ej: 50">
            </div>

            <button type="submit">Guardar Producto</button>
        </form>
    </div>

</body>
</html>