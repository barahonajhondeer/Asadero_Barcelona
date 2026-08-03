<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) { header("Location: login.html"); exit(); }

$conexion = new mysqli("localhost", "root", "", "asadero_barcelona");
if ($conexion->connect_error) { die("Error de conexión: " . $conexion->connect_error); }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mesa = isset($_POST['mesa']) ? $conexion->real_escape_string($_POST['mesa']) : 'Mesa 1';
    $detalles = isset($_POST['detalles']) ? $conexion->real_escape_string($_POST['detalles']) : 'Consumo general';
    $metodo_pago = isset($_POST['metodo_pago']) ? $conexion->real_escape_string($_POST['metodo_pago']) : 'Efectivo';
    $nota = isset($_POST['nota']) ? $conexion->real_escape_string($_POST['nota']) : '';

    // 1. Asegurar que existan las columnas necesarias en la tabla 'pedidos'
    $conexion->query("ALTER TABLE pedidos ADD COLUMN IF NOT EXISTS detalles TEXT");
    $conexion->query("ALTER TABLE pedidos ADD COLUMN IF NOT EXISTS descripcion TEXT");
    $conexion->query("ALTER TABLE pedidos ADD COLUMN IF NOT EXISTS metodo_pago VARCHAR(50) DEFAULT 'Efectivo'");
    $conexion->query("ALTER TABLE pedidos ADD COLUMN IF NOT EXISTS nota VARCHAR(255) DEFAULT ''");
    $conexion->query("ALTER TABLE pedidos ADD COLUMN IF NOT EXISTS estado VARCHAR(50) DEFAULT 'pendiente'");

    // 2. Obtener las columnas reales existentes
    $columnas_existentes = array();
    $res_cols = $conexion->query("SHOW COLUMNS FROM pedidos");
    if ($res_cols) {
        while ($col = $res_cols->fetch_assoc()) {
            $columnas_existentes[] = $col['Field'];
        }
    }

    // 3. Mapear campos automáticamente
    $campo_detalle = in_array('detalles', $columnas_existentes) ? 'detalles' : (in_array('descripcion', $columnas_existentes) ? 'descripcion' : 'detalles');
    $campo_mesa = in_array('mesa', $columnas_existentes) ? 'mesa' : (in_array('numero_mesa', $columnas_existentes) ? 'numero_mesa' : 'mesa');

    // 4. Guardar pedido
    $sql = "INSERT INTO pedidos ($campo_mesa, $campo_detalle, metodo_pago, nota, estado) 
            VALUES ('$mesa', '$detalles', '$metodo_pago', '$nota', 'pendiente')";

    if ($conexion->query($sql) === TRUE) {
        // Redirige enviando el parámetro '?nuevo=1' para que admin.php haga sonar el timbre
        header("Location: admin.php?nuevo=1");
        exit();
    } else {
        echo "Error al guardar el pedido: " . $conexion->error;
    }
}
?>