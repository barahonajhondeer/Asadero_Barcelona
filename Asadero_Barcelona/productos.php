<?php
include('conexion.php');

if (!isset($conn) && isset($conexion)) { $conn = $conexion; }
if (!isset($conn) && isset($con)) { $conn = $con; }

// AGREGAR PRODUCTO CON IMAGEN
if (isset($_POST['agregar'])) {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $precio = $_POST['precio'];
    $stock  = $_POST['stock'];
    
    $nombre_imagen = $_FILES['imagen']['name'];
    $ruta_temporal = $_FILES['imagen']['tmp_name'];
    
    if ($nombre_imagen != "") {
        $destino = "img/" . $nombre_imagen;
        move_uploaded_file($ruta_temporal, $destino);
    } else {
        $nombre_imagen = "default.jpg";
    }

    mysqli_query($conn, "INSERT INTO productos (nombre, precio, stock, imagen) VALUES ('$nombre', '$precio', '$stock', '$nombre_imagen')");
    header("Location: productos.php");
}

// RESTABLECER STOCK A TODOS
if (isset($_POST['recargar_stock'])) {
    mysqli_query($conn, "UPDATE productos SET stock = 20 WHERE stock <= 0 OR stock IS NULL");
    header("Location: productos.php");
}

// ACTUALIZAR STOCK INDIVIDUAL
if (isset($_POST['actualizar_stock_ind'])) {
    $id_prod = $_POST['id_producto'];
    $nuevo_stock = $_POST['nuevo_stock'];
    mysqli_query($conn, "UPDATE productos SET stock = $nuevo_stock WHERE id = $id_prod");
    header("Location: productos.php");
}

// ELIMINAR PRODUCTO
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    mysqli_query($conn, "DELETE FROM productos WHERE id = $id");
    header("Location: productos.php");
}

$productos = mysqli_query($conn, "SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos - Asadero Barcelona</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: middle; }
        th { background-color: #f4f4f4; }
        .img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; }
        .btn { padding: 8px 12px; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; color: white; display: inline-block; font-size: 14px; }
        .btn-green { background-color: #28a745; }
        .btn-orange { background-color: #fd7e14; }
        .btn-red { background-color: #dc3545; }
        .form-add { display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap; }
        .form-add input { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Gestión de Productos e Inventario</h2>
        
        <form method="POST" enctype="multipart/form-data" class="form-add">
            <input type="text" name="nombre" placeholder="Nombre (Ej: Seco de Pollo)" required>
            <input type="number" step="0.01" name="precio" placeholder="Precio ($)" required>
            <input type="number" name="stock" placeholder="Stock Inicial" required value="20">
            <input type="file" name="imagen" accept="image/*">
            <button type="submit" name="agregar" class="btn btn-green">Agregar Producto</button>
        </form>

        <form method="POST" style="margin-bottom: 15px;">
            <button type="submit" name="recargar_stock" class="btn btn-orange">📦 Llenar Stock a Todo (20 Unidades)</button>
        </form>

        <table>
            <tr>
                <th>Imagen</th>
                <th>ID</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Stock Actual</th>
                <th>Acciones</th>
            </tr>
            <?php while ($p = mysqli_fetch_assoc($productos)): ?>
            <tr>
                <td>
                    <img src="img/<?= !empty($p['imagen']) ? $p['imagen'] : 'default.jpg' ?>" class="img-thumb" onerror="this.src='https://via.placeholder.com/50?text=Plato'">
                </td>
                <td><?= $p['id'] ?></td>
                <td><strong><?= $p['nombre'] ?></strong></td>
                <td>$<?= number_format($p['precio'], 2) ?></td>
                <td>
                    <form method="POST" style="display: flex; gap: 5px;">
                        <input type="hidden" name="id_producto" value="<?= $p['id'] ?>">
                        <input type="number" name="nuevo_stock" value="<?= $p['stock'] ?>" style="width: 50px; padding: 4px;">
                        <button type="submit" name="actualizar_stock_ind" class="btn btn-green" style="padding: 4px 8px; font-size: 12px;">Guardar</button>
                    </form>
                </td>
                <td>
                    <a href="productos.php?eliminar=<?= $p['id'] ?>" class="btn btn-red" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <br>
        <a href="pedidos.php" class="btn btn-green" style="display: inline-block; width: 97%; text-align: center; font-size: 16px; font-weight: bold;">Ir a Pantalla de Pedidos Visual →</a>
    </div>
</body>
</html>