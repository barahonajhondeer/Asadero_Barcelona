<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('conexion.php');
if (!isset($conn) && isset($conexion)) { $conn = $conexion; }

if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = array(); }

// 1. AGREGAR AL CARRITO
if (isset($_POST['agregar_carrito'])) {
    $id = intval($_POST['id_producto']);
    $cant = intval($_POST['cantidad']);
    $res = mysqli_query($conn, "SELECT * FROM productos WHERE id = $id");
    if ($res && $prod = mysqli_fetch_assoc($res)) {
        if ($prod['stock'] >= $cant) {
            if (isset($_SESSION['carrito'][$id])) {
                $_SESSION['carrito'][$id]['cantidad'] += $cant;
            } else {
                $_SESSION['carrito'][$id] = array('nombre' => $prod['nombre'], 'precio' => $prod['precio'], 'cantidad' => $cant);
            }
        }
    }
    header("Location: pedidos.php");
    exit();
}

// 2. ELIMINAR ITEM
if (isset($_GET['eliminar_item'])) {
    unset($_SESSION['carrito'][intval($_GET['eliminar_item'])]);
    header("Location: pedidos.php");
    exit();
}

// 3. CONFIRMAR VENTA
if (isset($_POST['finalizar_compra']) && !empty($_SESSION['carrito'])) {
    $cliente = mysqli_real_escape_string($conn, $_POST['cliente']);
    $mesa = mysqli_real_escape_string($conn, $_POST['mesa']);
    $metodo_pago = mysqli_real_escape_string($conn, $_POST['metodo_pago']);
    $monto_recibido = floatval($_POST['monto_recibido']);
    $total = 0;

    foreach ($_SESSION['carrito'] as $item) { $total += $item['precio'] * $item['cantidad']; }

    if ($monto_recibido >= $total || $metodo_pago !== 'Efectivo') {
        if ($metodo_pago !== 'Efectivo') { $monto_recibido = $total; }
        $cambio = $monto_recibido - $total;

        $sql_pedido = "INSERT INTO pedidos (cliente, mesa, total, metodo_pago, estado) VALUES ('$cliente', '$mesa', '$total', '$metodo_pago', 'Pendiente')";
        if (mysqli_query($conn, $sql_pedido)) {
            $id_pedido = mysqli_insert_id($conn);
            foreach ($_SESSION['carrito'] as $id_prod => $item) {
                $cant = intval($item['cantidad']);
                $precio = floatval($item['precio']);
                mysqli_query($conn, "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio) VALUES ('$id_pedido', '$id_prod', '$cant', '$precio')");
                mysqli_query($conn, "UPDATE productos SET stock = stock - $cant WHERE id = $id_prod");
            }
            $_SESSION['ultimo_pago'] = array('monto_recibido' => $monto_recibido, 'cambio' => $cambio, 'metodo' => $metodo_pago);
            unset($_SESSION['carrito']);
            header("Location: nota_venta.php?id=$id_pedido");
            exit();
        }
    }
}

$productos = mysqli_query($conn, "SELECT * FROM productos WHERE stock > 0 ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tomar Pedido - Asadero Barcelona</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
        .flex-container { display: flex; gap: 20px; }
        .menu-container { flex: 2; display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 12px; text-align: center; background: #fff; display: flex; flex-direction: column; justify-content: space-between; }
        .card img { width: 100%; height: 110px; object-fit: cover; border-radius: 6px; }
        .cart-container { flex: 1; border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: #fff; height: fit-content; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #eee; padding: 8px 4px; text-align: left; }
        .input-text, select { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { padding: 8px 12px; border: none; cursor: pointer; color: white; border-radius: 4px; font-weight: bold; width: 100%; }
        .btn-green { background-color: #28a745; }
        .btn-red { background-color: #dc3545; padding: 3px 6px; text-decoration: none; font-size: 12px; color: white; border-radius: 3px; }
    </style>
</head>
<body>
    <?php include('menu_nav.php'); ?>

    <div class="flex-container">
        <div class="menu-container">
            <?php if ($productos && mysqli_num_rows($productos) > 0): ?>
                <?php while ($p = mysqli_fetch_assoc($productos)): ?>
                <div class="card">
                    <div>
                        <?php $foto = (!empty($p['imagen']) && file_exists('img/' . $p['imagen'])) ? 'img/' . $p['imagen'] : 'https://via.placeholder.com/150'; ?>
                        <img src="<?= $foto ?>">
                        <h4 style="margin: 5px 0;"><?= htmlspecialchars($p['nombre']) ?></h4>
                        <strong style="color: #28a745;">$<?= number_format($p['precio'], 2) ?></strong>
                    </div>
                    <form method="POST" action="pedidos.php" style="display:flex; gap:5px; margin-top:10px;">
                        <input type="hidden" name="id_producto" value="<?= $p['id'] ?>">
                        <input type="number" name="cantidad" value="1" min="1" max="<?= $p['stock'] ?>" style="width:50px; text-align:center;">
                        <button type="submit" name="agregar_carrito" class="btn btn-green">+ Agregar</button>
                    </form>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No hay productos registrados con stock disponible.</p>
            <?php endif; ?>
        </div>

        <div class="cart-container">
            <h3>Pedido Actual</h3>
            <table>
                <tr><th>Item</th><th>Cant.</th><th>Total</th><th></th></tr>
                <?php $gran_total = 0; foreach ($_SESSION['carrito'] as $id => $item): $subtotal = $item['precio'] * $item['cantidad']; $gran_total += $subtotal; ?>
                <tr>
                    <td><?= htmlspecialchars($item['nombre']) ?></td>
                    <td><?= $item['cantidad'] ?></td>
                    <td>$<?= number_format($subtotal, 2) ?></td>
                    <td><a href="pedidos.php?eliminar_item=<?= $id ?>" class="btn-red">X</a></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <h4>Total: $<?= number_format($gran_total, 2) ?></h4>

            <?php if (!empty($_SESSION['carrito'])): ?>
            <form method="POST" action="pedidos.php">
                <label><strong>N° de Mesa / Pedido:</strong></label>
                <select name="mesa" required>
                    <option value="Mesa 1">Mesa 1</option>
                    <option value="Mesa 2">Mesa 2</option>
                    <option value="Mesa 3">Mesa 3</option>
                    <option value="Mesa 4">Mesa 4</option>
                    <option value="Mesa 5">Mesa 5</option>
                    <option value="Para Llevar">Para Llevar</option>
                </select>

                <label><strong>Cliente:</strong></label>
                <input type="text" name="cliente" class="input-text" placeholder="Nombre del Cliente" required>
                
                <label><strong>Forma de Pago:</strong></label>
                <select name="metodo_pago" required>
                    <option value="Efectivo">💵 Efectivo</option>
                    <option value="Tarjeta">💳 Tarjeta (Débito / Crédito)</option>
                </select>

                <label><strong>Paga Con ($):</strong></label>
                <input type="number" step="0.01" value="<?= $gran_total ?>" name="monto_recibido" class="input-text" required>
                
                <button type="submit" name="finalizar_compra" class="btn btn-green">Confirmar Venta y Ticket</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>