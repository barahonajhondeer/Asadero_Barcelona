<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) { header("Location: login.html"); exit(); }

$conexion = new mysqli("localhost", "root", "", "asadero_barcelona");
if ($conexion->connect_error) { die("Error de conexión: " . $conexion->connect_error); }

$columnas = array();
$res_cols = $conexion->query("SHOW COLUMNS FROM pedidos");
if ($res_cols) {
    while ($col = $res_cols->fetch_assoc()) { $columnas[] = $col['Field']; }
}

$tiene_metodo_pago = in_array('metodo_pago', $columnas);
$tiene_estado = in_array('estado', $columnas);

$sql_entregadas = $tiene_estado ? "SELECT COUNT(*) AS total FROM pedidos WHERE estado = 'entregado'" : "SELECT COUNT(*) AS total FROM pedidos";
$res_entregadas = $conexion->query($sql_entregadas);
$total_entregadas = $res_entregadas ? $res_entregadas->fetch_assoc()['total'] : 0;

$pagos_efectivo = 0; $pagos_transferencia = 0; $pagos_tarjeta = 0;

if ($tiene_metodo_pago) {
    $res_efec = $conexion->query("SELECT COUNT(*) AS total FROM pedidos WHERE LOWER(metodo_pago) LIKE '%efectivo%' OR metodo_pago IS NULL OR metodo_pago = ''");
    if ($res_efec) $pagos_efectivo = $res_efec->fetch_assoc()['total'];

    $res_trans = $conexion->query("SELECT COUNT(*) AS total FROM pedidos WHERE LOWER(metodo_pago) LIKE '%transf%' OR LOWER(metodo_pago) LIKE '%transferencia%'");
    if ($res_trans) $pagos_transferencia = $res_trans->fetch_assoc()['total'];

    $res_tarj = $conexion->query("SELECT COUNT(*) AS total FROM pedidos WHERE LOWER(metodo_pago) LIKE '%tarjeta%' OR LOWER(metodo_pago) LIKE '%debito%' OR LOWER(metodo_pago) LIKE '%credito%'");
    if ($res_tarj) $pagos_tarjeta = $res_tarj->fetch_assoc()['total'];
} else {
    $pagos_efectivo = $total_entregadas;
}

$resultado_historial = $conexion->query("SELECT * FROM pedidos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ventas e Historial</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background-color: #f8f9fa; color: #333; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }

        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header-section h1 { color: #8b0000; font-size: 26px; font-weight: bold; }
        
        .btn-header { padding: 10px 18px; border: none; border-radius: 6px; font-weight: bold; font-size: 14px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-imprimir { background-color: #6c757d; color: white; margin-right: 10px; }
        .btn-volver { background-color: #0056b3; color: white; }

        .grid-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .card-stat { background: white; padding: 18px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 5px solid #ccc; }
        .card-stat.verde { border-left-color: #28a745; }
        .card-stat.amarillo { border-left-color: #ffc107; }
        .card-stat.azul { border-left-color: #17a2b8; }
        .card-stat.morado { border-left-color: #6f42c1; }
        .card-stat p { font-size: 13px; color: #6c757d; font-weight: bold; margin-bottom: 5px; }
        .card-stat h2 { font-size: 22px; color: #212529; }

        .search-box { width: 100%; padding: 12px 15px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; margin-bottom: 20px; outline: none; }
        
        .table-responsive { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead { background-color: #a71d2a; color: white; }
        th, td { padding: 14px 18px; border-bottom: 1px solid #e9ecef; font-size: 14px; }
        
        .badge-estado { background-color: #28a745; color: white; padding: 5px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; display: inline-block; }
        
        @media print { .btn-header, .search-box { display: none; } body { background-color: white; padding: 0; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h1>Reporte de Ventas e Historial de Procesamiento</h1>
            <div>
                <button onclick="window.print()" class="btn-header btn-imprimir">Imprimir Reporte</button>
                <a href="admin.php" class="btn-header btn-volver">Volver al Panel</a>
            </div>
        </div>

        <div class="grid-cards">
            <div class="card-stat verde"><p>Total Órdenes Entregadas</p><h2><?php echo $total_entregadas; ?> registros</h2></div>
            <div class="card-stat amarillo"><p>Pagos en Efectivo</p><h2><?php echo $pagos_efectivo; ?> registros</h2></div>
            <div class="card-stat azul"><p>Pagos por Transferencia</p><h2><?php echo $pagos_transferencia; ?> registros</h2></div>
            <div class="card-stat morado"><p>Pagos con Tarjeta</p><h2><?php echo $pagos_tarjeta; ?> registros</h2></div>
        </div>

        <input type="text" id="inputBuscar" class="search-box" placeholder="Filtrar por ubicación, producto o método de pago..." onkeyup="filtrarTabla()">

        <div class="table-responsive">
            <table id="tablaHistorial">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th style="width: 130px;">Ubicación</th>
                        <th>Detalle del Pedido y Método de Pago</th>
                        <th style="width: 120px; text-align: center;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado_historial && $resultado_historial->num_rows > 0): ?>
                        <?php while($fila = $resultado_historial->fetch_assoc()): 
                            $num_mesa = isset($fila['mesa']) ? $fila['mesa'] : (isset($fila['numero_mesa']) ? $fila['numero_mesa'] : '1');
                            $ubicacion = (strpos(strtolower($num_mesa), 'mesa') !== false) ? $num_mesa : "Mesa " . $num_mesa;

                            $detalle = isset($fila['detalles']) ? $fila['detalles'] : (isset($fila['descripcion']) ? $fila['descripcion'] : (isset($fila['producto']) ? $fila['producto'] : 'Consumo general'));
                            $metodo_pago = isset($fila['metodo_pago']) && !empty($fila['metodo_pago']) ? $fila['metodo_pago'] : 'Efectivo';
                            $nota = isset($fila['nota']) ? $fila['nota'] : '';
                            
                            $texto = htmlspecialchars($detalle) . " | 💳 Pago: " . htmlspecialchars($metodo_pago);
                            if(!empty($nota)) { $texto .= " | 📝 Nota: " . htmlspecialchars($nota); }
                        ?>
                        <tr>
                            <td><strong>#<?php echo $fila['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($ubicacion); ?></td>
                            <td><?php echo $texto; ?></td>
                            <td style="text-align: center;"><span class="badge-estado">Entregado</span></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #7f8c8d;">No hay historial de pedidos registrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function filtrarTabla() {
            let input = document.getElementById("inputBuscar").value.toLowerCase();
            let filas = document.querySelectorAll("#tablaHistorial tbody tr");
            filas.forEach(fila => {
                fila.style.display = fila.innerText.toLowerCase().includes(input) ? "" : "none";
            });
        }
    </script>
</body>
</html>