<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('conexion.php');
if (!isset($conn) && isset($conexion)) { $conn = $conexion; }

if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login.php");
    exit();
}

// Accion: Marcar como Despachado
if (isset($_GET['despachar'])) {
    $id_pedido = intval($_GET['despachar']);
    mysqli_query($conn, "UPDATE pedidos SET estado = 'Despachado' WHERE id = $id_pedido");
    header("Location: despachar.php");
    exit();
}

// Pedidos pendientes de despacho
$query = "SELECT * FROM pedidos WHERE estado != 'Despachado' OR estado IS NULL ORDER BY id DESC";
$res_pedidos = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Despacho y Cocina - Asadero Barcelona</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
        .grid-despacho { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 15px; margin-top: 15px; }
        .card-pedido { background: #fff; border: 2px solid #ffc107; border-radius: 8px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .mesa-title { font-size: 20px; font-weight: bold; color: #dc3545; margin: 0 0 5px 0; }
        .btn-despachar { background: #28a745; color: white; padding: 10px; border: none; width: 100%; font-weight: bold; border-radius: 4px; cursor: pointer; text-decoration: none; display: block; text-align: center; margin-top: 15px; }
        .btn-despachar:hover { background: #218838; }
        ul { padding-left: 20px; margin: 10px 0; }
        li { font-size: 15px; margin-bottom: 5px; }
    </style>
</head>
<body>

    <?php include('menu_nav.php'); ?>

    <h2>🔥 Pedidos Pendientes en Parrilla / Cocina</h2>

    <div class="grid-despacho">
        <?php if ($res_pedidos && mysqli_num_rows($res_pedidos) > 0): ?>
            <?php while ($p = mysqli_fetch_assoc($res_pedidos)): ?>
            <div class="card-pedido">
                <div class="mesa-title">
                    <?= !empty($p['mesa']) ? htmlspecialchars($p['mesa']) : 'Mesa 1' ?> 
                    <span style="font-size: 14px; color: #6c757d;">(#<?= $p['id'] ?>)</span>
                </div>
                <div><strong>Cliente:</strong> <?= !empty($p['cliente']) ? htmlspecialchars($p['cliente']) : 'Consumidor Final' ?></div>
                <div style="font-size: 12px; color: #666;"><strong>Hora:</strong> <?= $p['fecha'] ?></div>
                <hr>
                <strong>Platos:</strong>
                <ul>
                    <?php 
                    $id_p = $p['id'];
                    $items = mysqli_query($conn, "SELECT d.*, pr.nombre FROM detalle_pedidos d JOIN productos pr ON d.id_producto = pr.id WHERE d.id_pedido = $id_p");
                    
                    if ($items && mysqli_num_rows($items) > 0):
                        while ($it = mysqli_fetch_assoc($items)):
                    ?>
                        <li><strong><?= $it['cantidad'] ?>x</strong> <?= htmlspecialchars($it['nombre']) ?></li>
                    <?php 
                        endwhile;
                    else:
                        echo "<li>Pedido sin detalle desglosado</li>";
                    endif;
                    ?>
                </ul>
                <a href="despachar.php?despachar=<?= $p['id'] ?>" class="btn-despachar">✅ Marcar como Despachado</a>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="background: white; padding: 20px; border-radius: 6px; border: 1px solid #ddd; width: 100%;">
                <p style="margin: 0; font-size: 16px; color: #666;">
                    ℹ️ No hay pedidos pendientes por entregar en este momento.
                </p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>