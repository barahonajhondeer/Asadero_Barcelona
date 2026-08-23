<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('conexion.php');
if (!isset($conn) && isset($conexion)) { $conn = $conexion; }

if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// Obtener fecha seleccionada o por defecto HOY
$fecha_filtro = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

// Consulta de pedidos del día
$query = "SELECT * FROM pedidos WHERE DATE(fecha) = '$fecha_filtro' ORDER BY id DESC";
$res_pedidos = mysqli_query($conn, $query);

$total_dia = 0;
$total_efectivo = 0;
$total_tarjeta = 0;

$lista_pedidos = array();

if ($res_pedidos) {
    while ($p = mysqli_fetch_assoc($res_pedidos)) {
        $lista_pedidos[] = $p;
        $total_dia += $p['total'];
        $metodo = isset($p['metodo_pago']) ? $p['metodo_pago'] : 'Efectivo';
        
        if (strpos($metodo, 'Tarjeta') !== false) { 
            $total_tarjeta += $p['total']; 
        } else { 
            $total_efectivo += $p['total']; 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas - Asadero Barcelona</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
        .cards { display: flex; gap: 15px; margin-bottom: 20px; }
        .card { background: #fff; padding: 15px; border-radius: 8px; flex: 1; border: 1px solid #ddd; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .card h4 { margin: 0 0 5px 0; color: #555; }
        .card .amount { font-size: 22px; font-weight: bold; color: #28a745; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #343a40; color: white; }
        .btn { padding: 5px 10px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>

    <?php include('menu_nav.php'); ?>

    <h2>📊 Reporte de Ventas Diarias</h2>
    
    <form method="GET" action="reporte.php" style="margin-bottom: 20px;">
        <label><strong>Seleccionar Fecha:</strong> </label>
        <input type="date" name="fecha" value="<?= $fecha_filtro ?>">
        <button type="submit" style="padding: 5px 10px; cursor: pointer;">Filtrar</button>
    </form>

    <div class="cards">
        <div class="card">
            <h4>Total Recaudado</h4>
            <div class="amount">$<?= number_format($total_dia, 2) ?></div>
        </div>
        <div class="card">
            <h4>Efectivo 💵</h4>
            <div class="amount" style="color: #007bff;">$<?= number_format($total_efectivo, 2) ?></div>
        </div>
        <div class="card">
            <h4>Tarjetas 💳</h4>
            <div class="amount" style="color: #6c757d;">$<?= number_format($total_tarjeta, 2) ?></div>
        </div>
    </div>

    <h3>Detalle de Pedidos (<?= $fecha_filtro ?>)</h3>
    <table>
        <thead>
            <tr>
                <th>N° Pedido</th>
                <th>Mesa / Ubicación</th>
                <th>Fecha / Hora</th>
                <th>Cliente</th>
                <th>Forma de Pago</th>
                <th>Total</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($lista_pedidos)): ?>
                <?php foreach ($lista_pedidos as $row): ?>
                <tr>
                    <td>#<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></td>
                    <td><strong><?= !empty($row['mesa']) ? htmlspecialchars($row['mesa']) : 'Mesa 1' ?></strong></td>
                    <td><?= $row['fecha'] ?></td>
                    <td><?= htmlspecialchars($row['cliente']) ?></td>
                    <td><?= !empty($row['metodo_pago']) ? $row['metodo_pago'] : 'Efectivo' ?></td>
                    <td><strong>$<?= number_format($row['total'], 2) ?></strong></td>
                    <td><a href="nota_venta.php?id=<?= $row['id'] ?>" target="_blank" class="btn">🖨️ Ver Ticket</a></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7">No hay ventas registradas en esta fecha.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>