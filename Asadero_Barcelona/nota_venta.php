<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('conexion.php');
if (!isset($conn) && isset($conexion)) { $conn = $conexion; }

if (!isset($_GET['id'])) { die("Pedido no encontrado."); }
$id_pedido = intval($_GET['id']);

$res_pedido = mysqli_query($conn, "SELECT * FROM pedidos WHERE id = $id_pedido");
if (!$res_pedido || mysqli_num_rows($res_pedido) == 0) { die("Pedido inexistente."); }
$pedido = mysqli_fetch_assoc($res_pedido);

$res_detalle = mysqli_query($conn, "SELECT d.*, p.nombre FROM detalle_pedidos d JOIN productos p ON d.id_producto = p.id WHERE d.id_pedido = $id_pedido");

$monto_recibido = isset($_SESSION['ultimo_pago']['monto_recibido']) ? $_SESSION['ultimo_pago']['monto_recibido'] : $pedido['total'];
$cambio = isset($_SESSION['ultimo_pago']['cambio']) ? $_SESSION['ultimo_pago']['cambio'] : 0.00;
$metodo_pago = isset($pedido['metodo_pago']) ? $pedido['metodo_pago'] : 'Efectivo';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nota de Venta #<?= $pedido['id'] ?> - Asadero Barcelona</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 20px auto; padding: 15px; border: 1px solid #ccc; background: #fff; }
        .text-center { text-align: center; }
        .linea { border-bottom: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; font-size: 13px; border-collapse: collapse; }
        th, td { text-align: left; padding: 3px 0; }
        .right { text-align: right; }
        .btn-print { margin-top: 15px; width: 100%; padding: 8px; background: #007bff; color: white; border: none; cursor: pointer; font-weight: bold; border-radius: 4px; }
        .btn-back { display: block; margin-top: 5px; text-align: center; text-decoration: none; color: #333; font-size: 13px; }
        @media print { .no-print { display: none; } body { border: none; width: 100%; margin: 0; } }
    </style>
</head>
<body>

    <div class="text-center">
        <h2 style="margin: 0;">ASADERO BARCELONA</h2>
        <p style="margin: 5px 0; font-size: 12px;">El mejor sabor a la parrilla</p>
        <p style="margin: 0; font-size: 12px;">Nota de Venta N°: <strong>#<?= str_pad($pedido['id'], 5, '0', STR_PAD_LEFT) ?></strong></p>
        <p style="margin: 2px 0; font-size: 11px;"><?= isset($pedido['fecha']) ? $pedido['fecha'] : date('Y-m-d H:i') ?></p>
    </div>

    <div class="linea"></div>

    <p style="font-size: 13px; margin: 3px 0;"><strong>Ubicación:</strong> <?= isset($pedido['mesa']) ? $pedido['mesa'] : 'Mesa 1' ?></p>
    <p style="font-size: 13px; margin: 3px 0;"><strong>Cliente:</strong> <?= htmlspecialchars($pedido['cliente']) ?></p>

    <div class="linea"></div>

    <table>
        <thead>
            <tr>
                <th>Cant.</th>
                <th>Producto</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($res_detalle)): ?>
            <tr>
                <td><?= $row['cantidad'] ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td class="right">$<?= number_format($row['cantidad'] * $row['precio'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="linea"></div>

    <table>
        <tr>
            <td>Forma de Pago:</td>
            <td class="right"><strong><?= htmlspecialchars($metodo_pago) ?></strong></td>
        </tr>
        <tr>
            <td><strong>TOTAL A PAGAR:</strong></td>
            <td class="right"><strong>$<?= number_format($pedido['total'], 2) ?></strong></td>
        </tr>
        <tr>
            <td>Monto Recibido:</td>
            <td class="right">$<?= number_format($monto_recibido, 2) ?></td>
        </tr>
        <tr>
            <td><strong>Cambio / Vuelto:</strong></td>
            <td class="right"><strong>$<?= number_format($cambio, 2) ?></strong></td>
        </tr>
    </table>

    <div class="linea"></div>

    <p class="text-center" style="font-size: 12px; margin-top: 10px;">¡Gracias por su compra!<br>Vuelva pronto</p>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">🖨️ Imprimir Ticket</button>
        <a href="pedidos.php" class="btn-back">← Volver a Pedidos</a>
    </div>

</body>
</html>