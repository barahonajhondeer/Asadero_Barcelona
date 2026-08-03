<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) { header("Location: login.html"); exit(); }

$conexion = new mysqli("localhost", "root", "", "asadero_barcelona");
if ($conexion->connect_error) { die("Error de conexión: " . $conexion->connect_error); }

// Productos por defecto según tu diseño visual
$productos = [
    ["nombre" => "Pollo Entero + Papas", "precio" => 13.00, "imagen" => "https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?w=400"],
    ["nombre" => "Medio Pollo + Papas", "precio" => 7.00, "imagen" => "https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?w=400"],
    ["nombre" => "1/4 de Pollo Asado", "precio" => 4.00, "imagen" => "https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=400"],
    ["nombre" => "Arroz, Menestra y Pollo", "precio" => 5.50, "imagen" => "https://images.unsplash.com/photo-1544025162-d76694265947?w=400"],
    ["nombre" => "Papas Fritas Fam.", "precio" => 2.50, "imagen" => "https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=400"],
    ["nombre" => "Ensalada Fresca", "precio" => 2.00, "imagen" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400"],
    ["nombre" => "Gaseosa 1.5L", "precio" => 2.50, "imagen" => "https://images.unsplash.com/photo-1622483767028-3f66f32aef97?w=400"],
    ["nombre" => "Jugo Natural (Vaso)", "precio" => 1.50, "imagen" => "https://images.unsplash.com/photo-1613478223719-2ab802602423?w=400"]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asadero El Barcelona - Menú de Mesero</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background-color: #f4f6f9; color: #333; padding-bottom: 30px; }

        /* BARRA SUPERIOR ROJA */
        .top-bar {
            background-color: #a71d2a; color: white; padding: 12px 25px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .top-bar .title { font-size: 20px; font-weight: bold; display: flex; align-items: center; gap: 8px; }
        .top-bar .user-info { display: flex; align-items: center; gap: 15px; font-size: 14px; }
        .btn-logout {
            background-color: white; color: #a71d2a; text-decoration: none;
            padding: 6px 14px; border-radius: 4px; font-weight: bold; font-size: 13px;
        }

        /* CONTENEDOR PRINCIPAL */
        .main-layout {
            max-width: 1280px; margin: 20px auto; padding: 0 15px;
            display: grid; grid-template-columns: 1fr 360px; gap: 20px;
        }

        .section-title { font-size: 18px; font-weight: bold; color: #212529; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }

        /* GRID DE PRODUCTOS */
        .products-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;
        }
        .product-card {
            background: white; border-radius: 8px; padding: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06); text-align: center;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .product-card img { width: 100%; height: 110px; object-fit: cover; border-radius: 6px; margin-bottom: 8px; }
        .product-card h4 { font-size: 14px; color: #212529; font-weight: bold; margin-bottom: 4px; }
        .product-card .price { color: #a71d2a; font-weight: bold; font-size: 14px; margin-bottom: 8px; }
        
        .btn-add {
            background-color: #0056b3; color: white; border: none; padding: 8px;
            border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 13px;
            width: 100%; transition: background 0.2s;
        }
        .btn-add:hover { background-color: #004085; }

        /* PANEL DE RESUMEN DER */
        .summary-card {
            background: white; border-radius: 8px; padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06); height: fit-content;
        }
        .summary-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .summary-header h3 { color: #8b0000; font-size: 18px; }
        
        .btn-limpiar {
            background-color: #dc3545; color: white; border: none; padding: 4px 10px;
            border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer;
        }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: bold; color: #495057; margin-bottom: 5px; }
        .form-group select, .form-group textarea, .form-group input {
            width: 100%; padding: 8px 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 13px;
        }
        .form-group textarea { height: 100px; resize: none; }

        .btn-submit {
            width: 100%; background-color: #28a745; color: white; border: none;
            padding: 12px; border-radius: 6px; font-weight: bold; font-size: 15px;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-submit:hover { background-color: #218838; }

        @media (max-width: 992px) {
            .products-grid { grid-template-columns: repeat(2, 1fr); }
            .main-layout { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- BARRA DE NAVEGACIÓN -->
    <div class="top-bar">
        <div class="title">🍗 Asadero El Barcelona - Menú de Mesero</div>
        <div class="user-info">
            <span>👤 Mesero: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></span>
            <a href="logout.php" class="btn-logout">🚪 Cerrar Sesión</a>
        </div>
    </div>

    <!-- CONTENIDO -->
    <div class="main-layout">
        
        <!-- CATÁLOGO DE PRODUCTOS (IZQUIERDA) -->
        <div>
            <div class="section-title">🍽️ Seleccionar Productos del Menú</div>
            <div class="products-grid">
                <?php foreach($productos as $p): ?>
                    <div class="product-card">
                        <div>
                            <img src="<?php echo $p['imagen']; ?>" alt="<?php echo $p['nombre']; ?>">
                            <h4><?php echo $p['nombre']; ?></h4>
                            <div class="price">$<?php echo number_format($p['precio'], 2); ?></div>
                        </div>
                        <button type="button" class="btn-add" onclick="agregarProducto('<?php echo $p['nombre']; ?>')">+ Agregar</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- FORMULARIO RESUMEN (DERECHA) -->
        <div class="summary-card">
            <div class="summary-header">
                <h3>📋 Detalles del Pedido</h3>
                <button type="button" class="btn-limpiar" onclick="limpiarPedido()">🗑️ Limpiar</button>
            </div>

            <form action="guardar_pedido.php" method="POST">
                
                <div class="form-group">
                    <label>📍 Mesa / Ubicación:</label>
                    <select name="mesa" required>
                        <option value="" disabled selected>-- Seleccionar Mesa --</option>
                        <option value="Mesa 1">Mesa 1</option>
                        <option value="Mesa 2">Mesa 2</option>
                        <option value="Mesa 3">Mesa 3</option>
                        <option value="Mesa 4">Mesa 4</option>
                        <option value="Mesa 5">Mesa 5</option>
                        <option value="Para Llevar">Para Llevar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>🛒 Productos Añadidos:</label>
                    <textarea id="detalles" name="detalles" placeholder="Haz clic en 'Agregar' para sumar platos..." required readonly></textarea>
                </div>

                <div class="form-group">
                    <label>💳 Forma de Pago:</label>
                    <select name="metodo_pago" required>
                        <option value="Efectivo">💵 Efectivo</option>
                        <option value="Transferencia">📱 Transferencia</option>
                        <option value="Tarjeta">💳 Tarjeta (Débito/Crédito)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>📝 Observaciones (Opcional):</label>
                    <input type="text" name="nota" placeholder="Ej: Sin mayonesa, bien dorado...">
                </div>

                <button type="submit" class="btn-submit">🚀 Enviar Pedido a Cocina</button>
            </form>
        </div>

    </div>

    <script>
        function agregarProducto(nombre) {
            let area = document.getElementById("detalles");
            if (area.value.trim().length > 0) {
                area.value += ", " + nombre;
            } else {
                area.value = nombre;
            }
        }

        function limpiarPedido() {
            document.getElementById("detalles").value = "";
        }
    </script>
</body>
</html>