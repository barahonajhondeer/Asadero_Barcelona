<?php
// ==========================================
// 1. ACTUADORES DE ERRORES (EVITA LA PANTALLA EN BLANCO)
// ==========================================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ==========================================
// 2. CONEXIÓN A LA BASE DE DATOS
// ==========================================
include 'conexion.php'; 

// ==========================================
// 3. PROCESAR ACCIÓN DE DESPACHAR (HU-05)
// ==========================================
// Si el parrillero hace clic en "Despachar", se actualiza la hora de entrega y el estado
if (isset($_GET['despachar_id'])) {
    $id_pedido = intval($_GET['despachar_id']);
    $hora_actual = date('Y-m-d H:i:s');
    
    // Cambiamos el estado a 'Despachado' y guardamos la hora exacta de finalización
    $sql_update = "UPDATE pedidos SET estado = 'Despachado', hora_entrega = '$hora_actual' WHERE id = $id_pedido";
    mysqli_query($conexion, $sql_update);
    
    // Redireccionar para limpiar la URL
    header("Location: admin.php");
    exit();
}

// ==========================================
// 4. CONSULTA DE PEDIDOS PENDIENTES
// ==========================================
// Traemos solo los pedidos que están en cola ('Pendiente' o 'En preparación')
$sql_pedidos = "SELECT * FROM pedidos WHERE estado = 'Pendiente' OR estado = 'En preparación' ORDER BY hora_creacion ASC";
$resultado_pedidos = mysqli_query($conexion, $sql_pedidos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor de Cocina - Asadero El Barcelona</title>
    <style>
        /* Estilos Generales */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #c92127; /* Rojo Barcelona */
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Contenedor de Tarjetas */
        .contenedor-pedidos {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Tarjeta de Pedido */
        .tarjeta-pedido {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-top: 8px solid #2ecc71; /* Por defecto verde */
            transition: transform 0.2s;
        }
        .tarjeta-pedido:hover {
            transform: translateY(-5px);
        }

        /* Cabecera de la tarjeta */
        .tarjeta-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .mesa-num {
            font-size: 1.3rem;
            font-weight: bold;
            color: #2c3e50;
        }

        /* Estilos de los Tiempos (Semáforo) */
        .tiempo-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.85rem;
            color: white;
        }

        /* Clases de estado del Semáforo */
        .tiempo-normal {
            background-color: #2ecc71; /* Verde */
        }
        .tiempo-alerta {
            background-color: #e67e22; /* Naranja */
        }
        .tiempo-critico {
            background-color: #e74c3c; /* Rojo */
            animation: parpadeo 1s infinite alternate;
        }

        /* Animación para el rojo parpadeante */
        @keyframes parpadeo {
            from { opacity: 1; }
            to { opacity: 0.5; }
        }

        /* Detalles del Pedido */
        .detalles-pedido {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 20px;
            min-height: 80px;
        }
        .comentario {
            font-style: italic;
            color: #7f8c8d;
            font-size: 0.95rem;
            margin-top: 8px;
            background: #f9f9f9;
            padding: 5px;
            border-left: 3px solid #ccc;
        }

        /* Botón Despachar */
        .btn-despachar {
            display: block;
            text-align: center;
            background-color: #2c3e50;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.2s;
        }
        .btn-despachar:hover {
            background-color: #c92127; /* Cambia a rojo al pasar el mouse */
        }

        .sin-pedidos {
            text-align: center;
            grid-column: 1 / -1;
            font-size: 1.2rem;
            color: #7f8c8d;
            padding: 50px;
        }
    </style>
</head>
<body>

    <h1>Monitor de Cocina y Despacho - Asadero "El Barcelona"</h1>

    <div class="contenedor-pedidos">
        <?php
        if (mysqli_num_rows($resultado_pedidos) > 0) {
            while ($pedido = mysqli_fetch_assoc($resultado_pedidos)) {
                
                // ----------------------------------------------------
                // CÁLCULO DE MINUTOS TRANSCURRIDOS (Semáforo)
                // ----------------------------------------------------
                $hora_creacion = strtotime($pedido['hora_creacion']); // Hora en que el mesero envió la comanda
                $hora_actual = time(); // Hora del servidor en este instante
                
                // Diferencia en segundos dividida para 60 para obtener los minutos
                $minutos_transcurridos = floor(($hora_actual - $hora_creacion) / 60);

                // Clasificación de colores por tiempos:
                if ($minutos_transcurridos < 10) {
                    $clase_semaforo = 'tiempo-normal';  // Verde
                    $borde_tarjeta = '#2ecc71';
                } elseif ($minutos_transcurridos >= 10 && $minutos_transcurridos < 20) {
                    $clase_semaforo = 'tiempo-alerta';   // Naranja
                    $borde_tarjeta = '#e67e22';
                } else {
                    $clase_semaforo = 'tiempo-critico';  // Rojo Parpadeante
                    $borde_tarjeta = '#e74c3c';
                }
                ?>
                
                <!-- Tarjeta del Pedido Individual -->
                <div class="tarjeta-pedido" style="border-top: 8px solid <?php echo $borde_tarjeta; ?>;">
                    <div>
                        <div class="tarjeta-header">
                            <span class="mesa-num">Mesa #<?php echo $pedido['mesa']; ?></span>
                            <!-- Aquí se pinta el color según el semáforo de tiempo -->
                            <span class="tiempo-badge <?php echo $clase_semaforo; ?>">
                                Hace <?php echo $minutos_transcurridos; ?> min
                            </span>
                        </div>
                        
                        <div class="detalles-pedido">
                            <strong>Productos:</strong><br>
                            <?php echo nl2br($pedido['productos']); ?>
                            
                            <?php if (!empty($pedido['comentario'])): ?>
                                <div class="comentario">
                                    <strong>Nota:</strong> "<?php echo $pedido['comentario']; ?>"
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Acción para Despachar el Pedido -->
                    <a href="admin.php?despachar_id=<?php echo $pedido['id']; ?>" class="btn-despachar" onclick="return confirm('¿Confirmar que el pedido de la Mesa <?php echo $pedido['mesa']; ?> está listo para despachar?');">
                        Marcar como Listo / Despachar
                    </a>
                </div>

                <?php
            }
        } else {
            echo '<div class="sin-pedidos">No hay comandas activas en la cola de cocina. ¡Excelente trabajo! 😊</div>';
        }
        ?>
    </div>

</body>
</html>