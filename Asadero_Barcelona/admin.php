<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) { header("Location: login.html"); exit(); }

$conexion = new mysqli("localhost", "root", "", "asadero_barcelona");
if ($conexion->connect_error) { die("Error de conexión: " . $conexion->connect_error); }

$sql_pendientes = "SELECT * FROM pedidos WHERE estado = 'pendiente' OR estado IS NULL OR estado = 'en proceso' ORDER BY id ASC";
$resultado = $conexion->query($sql_pendientes);
$total_pendientes = $resultado ? $resultado->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Cocina - Asadero Barcelona</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background-color: #f4f6f9; color: #333; padding: 20px; }

        .navbar {
            background-color: #2c3e50; color: white; padding: 15px 20px;
            display: flex; justify-content: space-between; align-items: center;
            border-radius: 8px; margin-bottom: 25px;
        }
        .navbar a {
            color: white; text-decoration: none; padding: 8px 14px;
            border-radius: 4px; background-color: #34495e; font-weight: bold; margin-left: 5px;
        }
        .navbar a.btn-reporte { background-color: #8b0000; }
        .navbar a.btn-salir { background-color: #e74c3c; }

        .titulo-seccion { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .titulo-seccion h1 { font-size: 28px; color: #2c3e50; }
        .btn-probar { background-color: #f39c12; color: white; border: none; padding: 10px 15px; border-radius: 6px; font-weight: bold; cursor: pointer; }

        .grid-comandas {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;
        }
        .card-comanda {
            background: white; border-radius: 10px; padding: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08); border-left: 6px solid #f39c12;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .card-header h3 { font-size: 20px; color: #2c3e50; }
        
        .card-body { margin-bottom: 15px; }
        .card-body .num-comanda { font-weight: bold; font-size: 15px; color: #444; }
        .card-body .detalle { margin-top: 8px; font-size: 14px; color: #666; }
        .card-body .pago { margin-top: 8px; font-size: 13px; font-weight: bold; color: #0056b3; }
        
        .btn-despachar {
            width: 100%; background-color: #27ae60; color: white; border: none;
            padding: 12px; border-radius: 6px; font-weight: bold; font-size: 15px;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-despachar:hover { background-color: #219150; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div>👨‍🍳 <strong>Monitor Cocina</strong> | Usuario: <?php echo htmlspecialchars($_SESSION['usuario']); ?></div>
        <div>
            <a href="historial.php" class="btn-reporte">📊 Ver Reporte de Ventas</a>
            <a href="pedidos.php">📋 Tomar Pedido</a>
            <a href="logout.php" class="btn-salir">🚪 Salir</a>
        </div>
    </nav>

    <div class="titulo-seccion">
        <h1>👨‍🍳 Comandas Pendientes en Cocina</h1>
        <button onclick="reproducirTimbreManualmente()" class="btn-probar">🔔 Probar Sonido</button>
    </div>

    <div class="grid-comandas">
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while($p = $resultado->fetch_assoc()): 
                $num_mesa = isset($p['mesa']) ? $p['mesa'] : (isset($p['numero_mesa']) ? $p['numero_mesa'] : '1');
                $ubicacion = (strpos(strtolower($num_mesa), 'mesa') !== false) ? $num_mesa : "Mesa #" . $num_mesa;
                $detalle = isset($p['detalles']) ? $p['detalles'] : (isset($p['descripcion']) ? $p['descripcion'] : 'Sin detalle');
                $metodo = isset($p['metodo_pago']) ? $p['metodo_pago'] : 'Efectivo';
            ?>
                <div class="card-comanda">
                    <div>
                        <div class="card-header">
                            <h3><?php echo htmlspecialchars($ubicacion); ?></h3>
                        </div>
                        <div class="card-body">
                            <p class="num-comanda">Comanda #<?php echo $p['id']; ?></p>
                            <p class="detalle"><?php echo htmlspecialchars($detalle); ?></p>
                            <p class="pago">💳 Pago: <?php echo htmlspecialchars($metodo); ?></p>
                        </div>
                    </div>
                    <form action="despachar.php" method="POST" style="margin-top: 15px;">
                        <input type="hidden" name="id_pedido" value="<?php echo $p['id']; ?>">
                        <button type="submit" class="btn-despachar">✅ Marcar Listo / Despachar</button>
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="grid-column: 1/-1; color: #7f8c8d; font-size: 16px;">No hay comandas pendientes en cocina. 🎉</p>
        <?php endif; ?>
    </div>

    <!-- AUDIO DEL TIMBRE DE CAMPANA -->
    <audio id="sonidoTimbre" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <script>
        // Función para probar el botón manualmente
        function reproducirTimbreManualmente() {
            let timbre = document.getElementById("sonidoTimbre");
            if (timbre) { timbre.play(); }
        }

        // Detectar si se acaba de enviar un pedido nuevo para activar el timbre
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.get('nuevo') === '1') {
                let timbre = document.getElementById("sonidoTimbre");
                if (timbre) {
                    timbre.play().catch(function(error) {
                        console.log("Audio bloqueado por el navegador. Haz un clic en la pantalla para activar el sonido.");
                    });
                }

                // Limpiar la URL sin recargar
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });
    </script>
</body>
</html>